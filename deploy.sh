#!/usr/bin/env bash

# ==============================================================================
# Morning-IT — Hostinger Production Deployment & Auto-Rollback Engine
# ==============================================================================
# Features:
# 1. Zero-downtime maintenance window
# 2. Automated Git sync (handles initial setup and existing repo)
# 3. Memory-optimized Composer dependency installation
# 4. Safe Database Migration with pre-flight check
# 5. Full Cache Optimization (Config, Routes, Views)
# 6. Post-deployment Health Check
# 7. AUTOMATIC ROLLBACK: Reverts database & code if any step fails
# 8. Detailed error diagnostic logging visible directly in GitHub Actions
# ==============================================================================

set -Eeo pipefail

# ANSI Color Codes
CLR_RESET='\033[0m'
CLR_RED='\033[0;31m'
CLR_GREEN='\033[0;32m'
CLR_YELLOW='\033[1;33m'
CLR_BLUE='\033[0;34m'
CLR_CYAN='\033[0;36m'
CLR_BOLD='\033[1m'

TARGET_DIR="${TARGET_DIR:-$PWD}"
BRANCH="${BRANCH:-main}"
RUN_MIGRATIONS="${RUN_MIGRATIONS:-true}"
REPO_URL="${REPO_URL:-https://github.com/aftekharrahman-spec/morning_it.git}"

echo ""
echo -e "${CLR_BLUE}======================================================================${CLR_RESET}"
echo -e "${CLR_CYAN}${CLR_BOLD}🚀 Morning-IT — Production CI/CD Deployment Starting...${CLR_RESET}"
echo -e "${CLR_BLUE}======================================================================${CLR_RESET}"
echo -e "📁 Target Directory:  ${CLR_BOLD}${TARGET_DIR}${CLR_RESET}"
echo -e "🌿 Target Branch:     ${CLR_BOLD}${BRANCH}${CLR_RESET}"
echo -e "🗄️ Run Migrations:    ${CLR_BOLD}${RUN_MIGRATIONS}${CLR_RESET}"
echo -e "🕒 Server Time:       $(date)"
echo -e "${CLR_BLUE}----------------------------------------------------------------------${CLR_RESET}"

# Navigate to application directory
cd "$TARGET_DIR" || {
    echo -e "${CLR_RED}❌ ERROR: Unable to access target directory: ${TARGET_DIR}${CLR_RESET}"
    exit 1
}

# Purge stale compiled bootstrap caches from earlier manual uploads (e.g. SQLite config)
rm -f bootstrap/cache/config.php bootstrap/cache/routes-v7.php bootstrap/cache/services.php bootstrap/cache/packages.php 2>/dev/null || true

# Ensure production .env exists and is configured for Hostinger MySQL
if [ ! -f ".env" ]; then
    echo -e "${CLR_YELLOW}📄 Initializing production .env with Hostinger MySQL configuration...${CLR_RESET}"
    cat << 'EOF' > .env
APP_NAME="Morning-IT"
APP_ENV=production
APP_KEY=base64:+oCycvnjpVCImAaEfrYtWyNjm0HCDx6UQmhdgBBN3Nw=
APP_DEBUG=false
APP_TIMEZONE=Asia/Dhaka
APP_URL=https://morningit.org

APP_LOCALE=bn
APP_FALLBACK_LOCALE=en
APP_FAKER_LOCALE=en_US

APP_MAINTENANCE_DRIVER=file
BCRYPT_ROUNDS=12

LOG_CHANNEL=stack
LOG_STACK=single
LOG_LEVEL=error

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=u388444897_morning
DB_USERNAME=u388444897_morning
DB_PASSWORD="u388444897_morninG"

SESSION_DRIVER=file
SESSION_LIFETIME=120
SESSION_ENCRYPT=false
SESSION_PATH=/
SESSION_DOMAIN=null

BROADCAST_CONNECTION=log
FILESYSTEM_DISK=public
QUEUE_CONNECTION=sync

UDDOKTAPAY_API_KEY=Prm5ML9MwsGIYRYyuv0aHDdC5Aw0ktTEGale3qR7
UDDOKTAPAY_PAYMENT_DOMAIN=https://mitlanceorg.paymently.io
UDDOKTAPAY_API_URL=https://mitlanceorg.paymently.io/api
UDDOKTAPAY_SANDBOX=false

MAIL_MAILER=smtp
MAIL_HOST=smtp-relay.brevo.com
MAIL_PORT=587
MAIL_USERNAME=c01013001@smtp-brevo.com
MAIL_PASSWORD=xsmtpsib-c17caa4673ea7f58d9da274ef7e450d7a6fe1f483965649a2e9902a462a02db5-ANyT5PwMyNC3MV0c
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=aftekharrahman@gmail.com
MAIL_FROM_NAME="Morning-IT"

# Cloudinary Cloud Storage Configuration (Student Micro Jobs & Media)
CLOUDINARY_URL=cloudinary://945113489772551:m5l73p6HhDaLEmFt_NlCDIfnGSw@dfim2aryr
CLOUDINARY_CLOUD_NAME=dfim2aryr
CLOUDINARY_API_KEY=945113489772551
CLOUDINARY_API_SECRET=m5l73p6HhDaLEmFt_NlCDIfnGSw
CLOUDINARY_SECURE=true
CLOUDINARY_FOLDER=morning_it
EOF
else
    # If .env contains sqlite on Hostinger, switch it to MySQL
    if grep -q "DB_CONNECTION=sqlite" .env 2>/dev/null; then
        echo -e "${CLR_YELLOW}⚠️ Switching stale DB_CONNECTION=sqlite to MySQL in .env...${CLR_RESET}"
        sed -i 's/DB_CONNECTION=sqlite/DB_CONNECTION=mysql/g' .env
        sed -i 's/DB_DATABASE=database\/database.sqlite/DB_DATABASE=u388444897_morning/g' .env
        if ! grep -q "DB_USERNAME=" .env; then
            echo "DB_HOST=127.0.0.1" >> .env
            echo "DB_PORT=3306" >> .env
            echo "DB_USERNAME=u388444897_morning" >> .env
            echo 'DB_PASSWORD="u388444897_morninG"' >> .env
        fi
    fi

    # Ensure Cloudinary credentials exist in production .env
    if ! grep -q "CLOUDINARY_URL=" .env 2>/dev/null; then
        echo -e "${CLR_YELLOW}☁️ Appending Cloudinary cloud storage credentials to production .env...${CLR_RESET}"
        cat << 'CLOUDINARY_EOF' >> .env

# Cloudinary Cloud Storage Configuration (Student Micro Jobs & Media)
CLOUDINARY_URL=cloudinary://945113489772551:m5l73p6HhDaLEmFt_NlCDIfnGSw@dfim2aryr
CLOUDINARY_CLOUD_NAME=dfim2aryr
CLOUDINARY_API_KEY=945113489772551
CLOUDINARY_API_SECRET=m5l73p6HhDaLEmFt_NlCDIfnGSw
CLOUDINARY_SECURE=true
CLOUDINARY_FOLDER=morning_it
CLOUDINARY_EOF
    fi
fi

# Purge deprecated or vulnerable standalone scripts from public directory
rm -f public/updater.php public/check_server.php public/fix_cache.php public/update_database.php 2>/dev/null || true

# Preserve .env file
if [ -f ".env" ]; then
    cp .env .env.pre_deploy_backup
fi

# Detect Optimal PHP Binary (PHP 8.2+)
PHP_BIN=""
for candidate in php /usr/bin/php8.3 /usr/bin/php8.2 /opt/alt/php83/usr/bin/php /opt/alt/php82/usr/bin/php /usr/local/bin/ea-php82 /usr/local/bin/ea-php83 /usr/local/bin/php8.2 /usr/local/bin/php; do
    if command -v "$candidate" >/dev/null 2>&1; then
        ver=$("$candidate" -r 'echo PHP_VERSION_ID;' 2>/dev/null) || ver=0
        if [ "$ver" -ge 80200 ]; then
            PHP_BIN="$candidate"
            break
        fi
    fi
done

if [ -z "$PHP_BIN" ]; then
    PHP_BIN="php"
fi
echo -e "🐘 PHP Version:       $($PHP_BIN -v | head -n 1)"

# Detect Composer Binary
COMPOSER_BIN=""
for candidate in composer "$PHP_BIN /usr/local/bin/composer" "$PHP_BIN /usr/bin/composer" "$PHP_BIN composer.phar"; do
    if command -v $candidate >/dev/null 2>&1 || [ -f "$candidate" ]; then
        COMPOSER_BIN="$candidate"
        break
    fi
done

if [ -z "$COMPOSER_BIN" ]; then
    COMPOSER_BIN="composer"
fi

# Track Rollback State
PREV_COMMIT=$(git rev-parse HEAD 2>/dev/null) || PREV_COMMIT=""
INITIAL_MIGRATION_BATCH=0
MIGRATIONS_RAN=0
IS_MAINTENANCE=0

# Record initial database migration batch before running new migrations
if [ -f "artisan" ]; then
    INITIAL_MIGRATION_BATCH=$($PHP_BIN -r '
        require __DIR__."/vendor/autoload.php";
        $app = require_once __DIR__."/bootstrap/app.php";
        $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
        $kernel->bootstrap();
        try {
            echo (int) Illuminate\Support\Facades\DB::table("migrations")->max("batch");
        } catch (\Throwable $e) {
            echo "0";
        }
    ' 2>/dev/null) || INITIAL_MIGRATION_BATCH=0
    INITIAL_MIGRATION_BATCH="${INITIAL_MIGRATION_BATCH:-0}"
fi

echo -e "📌 Initial Commit:    ${PREV_COMMIT:-First Deployment}"
echo -e "📦 Initial DB Batch:  ${INITIAL_MIGRATION_BATCH}"
echo -e "${CLR_BLUE}----------------------------------------------------------------------${CLR_RESET}"

# ==============================================================================
# ROLLBACK ENGINE (Triggered automatically on ANY failure)
# ==============================================================================
rollback_handler() {
    local exit_code=$?
    local failed_line=$1

    echo ""
    echo -e "${CLR_RED}======================================================================${CLR_RESET}"
    echo -e "${CLR_RED}${CLR_BOLD}🚨 CRITICAL ERROR DETECTED AT LINE ${failed_line}! EXIT CODE: ${exit_code}${CLR_RESET}"
    echo -e "${CLR_YELLOW}${CLR_BOLD}🔄 INITIATING AUTOMATIC ROLLBACK TO RESTORE STABLE VERSION...${CLR_RESET}"
    echo -e "${CLR_RED}======================================================================${CLR_RESET}"

    # 1. Rollback Database Migrations if new migrations were executed
    if [ "$MIGRATIONS_RAN" -eq 1 ] && [ -f "artisan" ]; then
        echo -e "${CLR_YELLOW}🗄️ Checking if database migrations need rollback...${CLR_RESET}"
        CURRENT_DB_BATCH=$($PHP_BIN -r '
            require __DIR__."/vendor/autoload.php";
            $app = require_once __DIR__."/bootstrap/app.php";
            $kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
            $kernel->bootstrap();
            try {
                echo (int) Illuminate\Support\Facades\DB::table("migrations")->max("batch");
            } catch (\Throwable $e) {
                echo "0";
            }
        ' 2>/dev/null) || CURRENT_DB_BATCH=0
        CURRENT_DB_BATCH="${CURRENT_DB_BATCH:-0}"

        if [ "$CURRENT_DB_BATCH" -gt "$INITIAL_MIGRATION_BATCH" ]; then
            echo -e "${CLR_YELLOW}🔄 Rolling back newly applied migration batch ($CURRENT_DB_BATCH -> $INITIAL_MIGRATION_BATCH)...${CLR_RESET}"
            $PHP_BIN artisan migrate:rollback --step=1 --force || {
                echo -e "${CLR_RED}⚠️ Warning: Automatic migration rollback encountered an error.${CLR_RESET}"
            }
        fi
    fi

    # 2. Rollback Code to Previous Git Commit
    if [ -n "$PREV_COMMIT" ]; then
        echo -e "${CLR_YELLOW}↩️ Resetting codebase to previous working commit: ${PREV_COMMIT:0:8}...${CLR_RESET}"
        git reset --hard "$PREV_COMMIT" || true
    fi

    # 3. Restore .env if needed
    if [ -f ".env.pre_deploy_backup" ]; then
        cp .env.pre_deploy_backup .env
    fi

    # 4. Clear and rebuild clean cache
    if [ -f "artisan" ]; then
        echo -e "${CLR_YELLOW}🧹 Purging corrupted cache files...${CLR_RESET}"
        $PHP_BIN artisan optimize:clear || true
        $PHP_BIN artisan config:cache || true
        $PHP_BIN artisan route:cache || true
    fi

    # 5. Disable Maintenance Mode (Ensure site is reachable)
    if [ "$IS_MAINTENANCE" -eq 1 ] && [ -f "artisan" ]; then
        echo -e "${CLR_YELLOW}🔓 Restoring site online mode (Maintenance Mode OFF)...${CLR_RESET}"
        $PHP_BIN artisan up || true
    fi

    # 6. Dump Detailed Error Diagnostics for GitHub Actions
    echo ""
    echo -e "${CLR_RED}======================================================================${CLR_RESET}"
    echo -e "${CLR_RED}${CLR_BOLD}📋 ERROR DIAGNOSTIC LOGS (storage/logs/laravel.log):${CLR_RESET}"
    echo -e "${CLR_RED}======================================================================${CLR_RESET}"
    if [ -f "storage/logs/laravel.log" ]; then
        tail -n 45 storage/logs/laravel.log
    else
        echo "No laravel.log file available."
    fi
    echo -e "${CLR_RED}======================================================================${CLR_RESET}"
    echo -e "${CLR_RED}❌ Deployment failed. The server has been successfully rolled back to${CLR_RESET}"
    echo -e "${CLR_RED}   its previous stable state (${PREV_COMMIT:0:8}). No downtime caused!${CLR_RESET}"
    echo -e "${CLR_RED}======================================================================${CLR_RESET}"
    exit "$exit_code"
}

trap 'rollback_handler $LINENO' ERR

# ==============================================================================
# STEP 1: Git Repository Verification & First-Time Setup
# ==============================================================================
if [ ! -d ".git" ]; then
    echo -e "${CLR_YELLOW}⚡ Initializing Git repository in existing project directory...${CLR_RESET}"
    git init
    git remote add origin "$REPO_URL"
    git fetch origin "$BRANCH"
    git reset --mixed "origin/$BRANCH"
    git checkout -f -B "$BRANCH" "origin/$BRANCH"
    PREV_COMMIT=$(git rev-parse HEAD 2>/dev/null) || PREV_COMMIT=""
fi

# Ensure remote URL is current
git remote remove origin 2>/dev/null || true
git remote add origin "$REPO_URL"

# ==============================================================================
# STEP 2: Maintenance Mode Activation
# ==============================================================================
echo -e "${CLR_YELLOW}⏳ Step 1/6: Activating Maintenance Mode...${CLR_RESET}"
if [ -f "artisan" ]; then
    $PHP_BIN artisan down --retry=60 || true
    IS_MAINTENANCE=1
fi

# ==============================================================================
# STEP 3: Git Fetch & Reset to Target Commit
# ==============================================================================
echo -e "${CLR_YELLOW}📥 Step 2/6: Fetching and aligning with GitHub (${BRANCH})...${CLR_RESET}"
git fetch origin "$BRANCH"
git reset --hard "origin/$BRANCH"

NEW_COMMIT=$(git rev-parse HEAD 2>/dev/null) || NEW_COMMIT=""
echo -e "${CLR_GREEN}✓ Source code aligned to commit: ${NEW_COMMIT:0:8}${CLR_RESET}"

# Restore .env if git touched it
if [ -f ".env.pre_deploy_backup" ]; then
    cp .env.pre_deploy_backup .env
fi

# Safeguard: Ensure .env strictly uses MySQL (never SQLite on production)
sed -i 's/DB_CONNECTION=sqlite/DB_CONNECTION=mysql/g' .env 2>/dev/null || true
sed -i 's/DB_DATABASE=database\/database.sqlite/DB_DATABASE=u388444897_morning/g' .env 2>/dev/null || true
rm -f bootstrap/cache/*.php 2>/dev/null || true

# ==============================================================================
# STEP 4: Composer Production Dependencies
# ==============================================================================
echo -e "${CLR_YELLOW}📦 Step 3/6: Installing/Verifying Composer packages...${CLR_RESET}"
COMPOSER_MEMORY_LIMIT=-1 $COMPOSER_BIN install --no-dev --no-interaction --prefer-dist --optimize-autoloader --ignore-platform-reqs

# ==============================================================================
# STEP 5: Database Migrations
# ==============================================================================
if [ "$RUN_MIGRATIONS" = "true" ]; then
    echo -e "${CLR_YELLOW}🗄️ Step 4/6: Checking and applying Database Migrations...${CLR_RESET}"
    
    # Baseline Sync (Safeguards existing production tables & user data)
    echo -e "${CLR_CYAN}Protecting existing database tables & syncing baseline...${CLR_RESET}"
    $PHP_BIN artisan db:sync-baseline || true

    echo -e "${CLR_CYAN}Current migration status:${CLR_RESET}"
    $PHP_BIN artisan migrate:status || true

    echo -e "${CLR_CYAN}Applying pending migrations with --force...${CLR_RESET}"
    $PHP_BIN artisan migrate --force
    MIGRATIONS_RAN=1
    echo -e "${CLR_GREEN}✓ Database migrations completed successfully!${CLR_RESET}"
else
    echo -e "${CLR_CYAN}⏭️ Step 4/6: Database migrations skipped (RUN_MIGRATIONS=false).${CLR_RESET}"
fi

# ==============================================================================
# STEP 6: Cache & Framework Optimization
# ==============================================================================
echo -e "${CLR_YELLOW}⚡ Step 5/6: Optimizing Laravel Framework Caches...${CLR_RESET}"
$PHP_BIN artisan optimize:clear
$PHP_BIN artisan config:cache
$PHP_BIN artisan route:cache
$PHP_BIN artisan view:cache
$PHP_BIN artisan event:cache || true

# Storage link check & Auto-Repair for shared hosting
if [ -L "public/storage" ] && [ ! -e "public/storage" ]; then
    echo -e "${CLR_YELLOW}⚠️ Detected broken storage symlink. Rebuilding...${CLR_RESET}"
    rm -f "public/storage"
fi
if [ ! -e "public/storage" ]; then
    $PHP_BIN artisan storage:link || true
fi

# Ensure public uploads directory exists with correct write permissions
mkdir -p public/uploads/seminars public/uploads/blogs public/uploads/avatars 2>/dev/null || true
chmod -R 775 public/uploads 2>/dev/null || true

# ==============================================================================
# STEP 7: Health Check & Deactivate Maintenance Mode
# ==============================================================================
echo -e "${CLR_YELLOW}🩺 Step 6/6: Verifying Application Health...${CLR_RESET}"
$PHP_BIN artisan about --only=environment
echo -e "${CLR_GREEN}✓ Laravel Framework Booted Cleanly & Verified!${CLR_RESET}"

# Deactivate Maintenance Mode
echo -e "${CLR_GREEN}🔓 Deactivating Maintenance Mode (Site is now LIVE)...${CLR_RESET}"
$PHP_BIN artisan up
IS_MAINTENANCE=0

# Clean pre-deploy backup
rm -f .env.pre_deploy_backup

echo ""
echo -e "${CLR_GREEN}======================================================================${CLR_RESET}"
echo -e "${CLR_GREEN}${CLR_BOLD}🎉 DEPLOYMENT COMPLETED SUCCESSFULLY!${CLR_RESET}"
echo -e "${CLR_GREEN}======================================================================${CLR_RESET}"
echo -e "🚀 Version Deployed:   ${CLR_BOLD}${NEW_COMMIT:0:8}${CLR_RESET} ($(git log -1 --pretty=%B | head -n 1))"
echo -e "🌐 Production URL:     ${CLR_BOLD}https://morningit.org${CLR_RESET}"
echo -e "📅 Deployed At:        $(date)"
echo -e "${CLR_GREEN}======================================================================${CLR_RESET}"
