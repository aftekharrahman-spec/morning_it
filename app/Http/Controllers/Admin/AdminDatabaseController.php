<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\File;
use PDO;
use Exception;

class AdminDatabaseController extends Controller
{
    /**
     * Display the Database & Migration Manager dashboard.
     */
    public function index()
    {
        // 1. Detect Current Database Status
        $currentStatus = [
            'connected' => false,
            'driver' => config('database.default'),
            'host' => config('database.connections.' . config('database.default') . '.host') ?? 'localhost',
            'port' => config('database.connections.' . config('database.default') . '.port') ?? '3306',
            'database' => config('database.connections.' . config('database.default') . '.database'),
            'username' => config('database.connections.' . config('database.default') . '.username') ?? '',
            'tables_count' => 0,
            'server_version' => 'Unknown',
            'error_message' => null,
        ];

        try {
            DB::connection()->getPdo();
            $currentStatus['connected'] = true;

            if ($currentStatus['driver'] === 'sqlite') {
                $tables = DB::select("SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%'");
                $currentStatus['tables_count'] = count($tables);
                $currentStatus['server_version'] = 'SQLite ' . (DB::select("SELECT sqlite_version() as version")[0]->version ?? '');
            } else {
                $tables = DB::select('SHOW TABLES');
                $currentStatus['tables_count'] = count($tables);
                $versionRow = DB::select('SELECT VERSION() as version');
                $currentStatus['server_version'] = 'MySQL ' . ($versionRow[0]->version ?? '');
            }
        } catch (Exception $e) {
            $currentStatus['connected'] = false;
            $currentStatus['error_message'] = $e->getMessage();
        }

        // 2. Read values from active .env file
        $envPath = base_path('.env');
        $envValues = [
            'DB_CONNECTION' => env('DB_CONNECTION', 'sqlite'),
            'DB_HOST' => env('DB_HOST', '127.0.0.1'),
            'DB_PORT' => env('DB_PORT', '3306'),
            'DB_DATABASE' => env('DB_DATABASE', 'database/database.sqlite'),
            'DB_USERNAME' => env('DB_USERNAME', 'root'),
            'DB_PASSWORD' => env('DB_PASSWORD', ''),
        ];

        if (File::exists($envPath)) {
            $envContent = File::get($envPath);
            foreach ($envValues as $key => $defaultVal) {
                if (preg_match("/^{$key}=(.*)$/m", $envContent, $matches)) {
                    $val = trim($matches[1]);
                    // Strip surrounding quotes
                    if (str_starts_with($val, '"') && str_ends_with($val, '"')) {
                        $val = substr($val, 1, -1);
                    } elseif (str_starts_with($val, "'") && str_ends_with($val, "'")) {
                        $val = substr($val, 1, -1);
                    }
                    $envValues[$key] = $val;
                }
            }
        }

        // 3. Check if production SQL dump exists
        $sqlDumpExists = File::exists(base_path('morning_it_database.sql'));
        $sqlDumpSize = $sqlDumpExists ? round(File::size(base_path('morning_it_database.sql')) / 1024, 2) . ' KB' : null;

        return view('admin.database.index', compact('currentStatus', 'envValues', 'sqlDumpExists', 'sqlDumpSize'));
    }

    /**
     * Test a Database Connection using submitted credentials without changing .env.
     */
    public function testConnection(Request $request)
    {
        $driver = $request->input('db_connection', 'mysql');
        $host = trim($request->input('db_host', '127.0.0.1'));
        $port = trim($request->input('db_port', '3306'));
        $database = trim($request->input('db_database', ''));
        $username = trim($request->input('db_username', ''));
        $password = $request->input('db_password', '');

        if ($driver === 'sqlite') {
            $dbPath = base_path($database);
            if (!File::exists($dbPath)) {
                return response()->json([
                    'success' => false,
                    'message' => "SQLite database file not found at: {$dbPath}",
                ], 422);
            }

            try {
                $pdo = new PDO("sqlite:{$dbPath}");
                $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
                $version = $pdo->query('SELECT sqlite_version()')->fetchColumn();

                return response()->json([
                    'success' => true,
                    'message' => "SQLite connection successful! Version: {$version}",
                ]);
            } catch (Exception $e) {
                return response()->json([
                    'success' => false,
                    'message' => 'SQLite connection failed: ' . $e->getMessage(),
                ], 422);
            }
        }

        // MySQL Connection Test
        if (empty($database)) {
            return response()->json([
                'success' => false,
                'message' => 'Database name is required for MySQL connection.',
            ], 422);
        }

        try {
            $dsn = "mysql:host={$host};port={$port};dbname={$database};charset=utf8mb4";
            $options = [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_TIMEOUT => 5, // 5 seconds timeout
            ];

            $pdo = new PDO($dsn, $username, $password, $options);
            $version = $pdo->query('SELECT VERSION()')->fetchColumn();

            return response()->json([
                'success' => true,
                'message' => "MySQL connection successful! Connected to {$database} on {$host}:{$port} (Server: {$version})",
                'server_version' => $version,
            ]);
        } catch (Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'MySQL connection failed: ' . $e->getMessage(),
            ], 422);
        }
    }

    /**
     * Save Database Configuration into .env file.
     */
    public function save(Request $request)
    {
        $request->validate([
            'db_connection' => 'required|in:mysql,sqlite',
            'db_database' => 'required|string',
        ]);

        $connection = $request->input('db_connection');
        $host = trim($request->input('db_host', '127.0.0.1'));
        $port = trim($request->input('db_port', '3306'));
        $database = trim($request->input('db_database'));
        $username = trim($request->input('db_username', ''));
        $password = $request->input('db_password', '');

        $envPath = base_path('.env');
        if (!File::exists($envPath)) {
            return back()->with('error', '.env file not found in project root directory.');
        }

        // 1. Create a safe backup of .env
        File::copy($envPath, base_path('.env.backup'));

        // 2. Prepare Updates
        $updates = [
            'DB_CONNECTION' => $connection,
            'DB_HOST' => $host,
            'DB_PORT' => $port,
            'DB_DATABASE' => $database,
            'DB_USERNAME' => $username,
            'DB_PASSWORD' => $password,
        ];

        $envContent = File::get($envPath);

        foreach ($updates as $key => $value) {
            // Escape quotes and wrap with quotes if contains spaces or special characters
            $formattedValue = $this->formatEnvValue($value);

            if (preg_match("/^{$key}=(.*)$/m", $envContent)) {
                $envContent = preg_replace("/^{$key}=(.*)$/m", "{$key}={$formattedValue}", $envContent);
            } else {
                $envContent .= "\n{$key}={$formattedValue}";
            }
        }

        File::put($envPath, $envContent);

        // 3. Clear configuration caches so changes take effect immediately
        try {
            Artisan::call('config:clear');
            Artisan::call('cache:clear');
        } catch (Exception $e) {
            // Non-fatal cache clearing error
        }

        return redirect()->route('admin.database.index')
            ->with('success', 'Database configuration saved successfully to .env and applied! You can now run migrations.');
    }

    /**
     * Run Database Migrations (1-Click Migrate).
     */
    public function runMigration(Request $request)
    {
        try {
            // Ensure connection is functional
            DB::purge();
            DB::reconnect();

            // Run migration with --force for production
            Artisan::call('migrate', ['--force' => true]);
            $output = Artisan::output();

            if (empty(trim($output))) {
                $output = "Nothing to migrate. All database tables are already up to date!";
            }

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Database migration completed successfully!',
                    'output' => $output,
                ]);
            }

            return back()->with('success', 'Database migration executed successfully!')->with('migration_output', $output);
        } catch (Exception $e) {
            $errorMessage = $e->getMessage();

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Migration failed: ' . $errorMessage,
                    'output' => $errorMessage,
                ], 500);
            }

            return back()->with('error', 'Migration failed: ' . $errorMessage);
        }
    }

    /**
     * Import the Morning-IT SQL dump file (morning_it_database.sql).
     */
    public function importSql(Request $request)
    {
        $sqlPath = base_path('morning_it_database.sql');

        if (!File::exists($sqlPath)) {
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => 'morning_it_database.sql file not found.'], 404);
            }
            return back()->with('error', 'morning_it_database.sql file not found.');
        }

        try {
            $sql = File::get($sqlPath);

            // Execute SQL statements using current PDO connection
            DB::unprepared($sql);

            $output = "SQL Dump (morning_it_database.sql) imported successfully into the current database! All tables, settings, and records have been populated.";

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => true,
                    'message' => 'SQL dump imported successfully!',
                    'output' => $output,
                ]);
            }

            return back()->with('success', $output);
        } catch (Exception $e) {
            $errorMessage = $e->getMessage();

            if ($request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'SQL Import failed: ' . $errorMessage,
                    'output' => $errorMessage,
                ], 500);
            }

            return back()->with('error', 'SQL Import failed: ' . $errorMessage);
        }
    }

    /**
     * Format environment variable value with quotes if needed.
     */
    protected function formatEnvValue($value): string
    {
        $val = (string)$value;
        if ($val === '') {
            return '';
        }

        // If contains spaces, quotes, or special shell chars, wrap in double quotes
        if (preg_match('/\s|[#"\']/', $val)) {
            $escaped = str_replace('"', '\"', $val);
            return "\"{$escaped}\"";
        }

        return $val;
    }
}
