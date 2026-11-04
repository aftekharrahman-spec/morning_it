# Morning-IT® — Institutional Portal, Live Class Hub & Student Micro-Job Platform

> **Official Slogan:** *"IT'S NOT OVER TILL IT'S OVER"*  
> **Client:** Morning-IT Skill Development Center  
> **Agency / Creator:** Ruhit rahman?Brotech It  
> **Tech Stack:** Laravel 11.x (PHP 8.2+), MySQL 8.x / SQLite, Tailwind CSS, Alpine.js, Blade Engine  

---

## 🌟 Key Highlights & Delivered Modules

### 1. Module 1: Institutional Website & Live Class Hub
- **SaaS Creative Design:** Signature **Sunrise Orange (`#F37021`)** & **Golden Amber (`#FFAA33`)** styling with arch image masks, floating live stats cards, and rotating text stamps (`"• LEARN • PRACTICE • EARN • REPEAT •"`).
- **Comprehensive Public Pages:**
  - `Home (/)`: Hero section, live class alert bar, featured courses, interactive 3-step micro-job roadmap, live activity ticker, student reviews, and FAQs.
  - `About Us (/about-us)`: Institutional essence, executive leadership speech, and milestones.
  - `Our Students (/our-students)`: Top weekly student earners leaderboard (🥇 Gold, 🥈 Silver, 🥉 Bronze), portfolios, and testimonials.
  - `Courses (/courses & /courses/{slug})`: Category filtering, detailed curriculum timelines, and instant admission lead capture.
  - `Instructors (/instructors)`: Mentor directory with ratings and skill badges.
  - `Live Classes (/live-classes)`: Categorized timetable, live countdown clocks, pulsing red radar badges, Google Meet 1-click join, and lecture slide replays.
  - `Notices (/notices)` & `Blog (/blog)`: Circular downloads and SEO-optimized tutorials.
  - `Contact Us (/contact)`: Interactive lead form and Google Maps embed.

### 2. Module 2: Student Micro-Job Portal & Payout Engine
- **Task Types:** SMM (Like/Follow/Share), Active Tab Blog Reading Timers (30s-60s), Do-Follow / No-Follow Backlinks, and Guest Posting.
- **Proof Verification:** Text and screenshot proof upload with automated MIME/size validation.
- **Anti-Fraud Protections:** Duplicate submission prevention (`UNIQUE(job_id, user_id)`), first-party blog-reading sessions with server-counted active time, progress telemetry, and comprehension answers.
- **Student Wallet:** Real-time balances (*Available Balance*, *Pending Under Review*, *Total Withdrawn*) and transaction ledger.
- **Payout Engine:** 1-Click withdrawal requests for **bKash**, **Nagad**, **Rocket**, and **Bank Transfer** (Min: ৳ 100).
- **Admin Review Center:**
  - Side-by-side screenshot and proof preview modal.
  - **Approve & Credit:** Instantly credits student wallet and increments job completed slots.
  - **Reject with Feedback:** Required rejection reason with automatic balance rollback.
  - **Payout Disbursements:** Admin logs Transaction ID (`TrxID`) to approve payments.
  - **Dynamic Meet Links & Live Switcher:** 1-Click "Go Live" toggle and instant meeting URL updater.

### Blog Reading Session Controls
- Admins must bind each `blog_read` task to a published, non-empty article, set a 30–7,200 second minimum active reading time, and provide three comprehension questions. Existing unconfigured blog tasks are hidden from students and cannot use the generic proof-submission route.
- The server accrues time only across heartbeats no more than 25 seconds apart. Losing page/window focus pauses the session; a pause longer than five minutes, the third focus loss, or a session older than three hours invalidates that attempt. Submission requires the configured active time, at least 90% reported article progress, and answers to all three questions.
- Browser focus and scroll values are client telemetry, not tamper-proof proof. A normal web app cannot lock the user's browser, other tabs, or other applications. Submissions remain pending until an administrator reviews them; reading completion never credits a wallet automatically.
- Run the focused regression suite with `php artisan test --filter=BlogReadingSecurityTest`.

---

## 🚀 Quick Setup & Installation

### Step 1: Clone or Navigate to Directory
```bash
cd "Morning IT"
```

### Step 2: Install Composer Dependencies
```bash
composer install
```

### Step 3: Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

### Step 4: Run Migrations & Seeders
```bash
# To run with SQLite:
touch database/database.sqlite
php artisan migrate:fresh --seed

# To run with MySQL:
# Configure DB credentials in .env and run:
# php artisan migrate:fresh --seed
```

### Step 5: Link Storage for Student Proofs
```bash
php artisan storage:link
```

### Step 6: Start Local Development Server
```bash
php artisan serve
```
Open **`http://localhost:8000`** in your browser.

---

## 🔑 Demo Access Credentials

| Role | Email | Password | Quick Fast-Login Link |
|---|---|---|---|
| **Admin & Moderator** | `admin@morning-it.com` | `password123` | `http://localhost:8000/demo-login/admin` |
| **Student Trainee** | `student@morning-it.com` | `password123` | `http://localhost:8000/demo-login/student` |

---

## 🎨 Brand Design Tokens & CSS Variables

```css
:root {
  --morning-primary: #F37021; /* Sunrise Orange */
  --morning-amber: #FFAA33;   /* Golden Amber */
  --morning-yellow: #FDB813;  /* Sunburst Warm Yellow */
  --morning-dark-bg: #0B0C10; /* Deep Space Canvas */
  --morning-dark-surface: #141721; /* Surface Dark Slate */
  --morning-border-dark: #222738;
}
```
Typography:
- **Headings:** `Outfit`, `Poppins`
- **Body UI:** `Plus Jakarta Sans`, `Inter`
- **Monospace Financials / Timers:** `JetBrains Mono`
