# Project Technical Specification & Implementation Guide — Morning-IT

## 1. Project Overview & Meta Information
* **Project Name:** Morning-IT Institutional Portal, Live Class System & Student Micro-Job Platform
* **Service Provider:** DiGi Invention Agency
* **Client:** Morning-IT (IT Training & Skill Development Center)
* **Core Technology Stack:** Laravel 11.x (PHP 8.2+), MySQL 8.x, Tailwind CSS, Alpine.js, Blade Engine
* **Execution Framework:** Anti Gravity Architecture Standards

---

## 2. Comprehensive System Architecture & Modules

### 2.1. Module 1: Institutional Website & Content Management System
A complete brand presence for Morning-IT featuring:
1. **Home Page (`/`):** SaaS-style creative hero section, live class ticker, course highlights, micro-job roadmap, student success metrics, testimonials, and FAQs.
2. **About Us (`/about-us`):** Institutional mission, vision, history, management speech, and core educational philosophy.
3. **About Our Students (`/our-students`):** Student success gallery, leaderboard of top earners, student project showcase, and video reviews.
4. **Courses Catalog (`/courses` & `/courses/{slug}`):** Comprehensive course breakdown (Spoken English, SEO, SMM, Web Dev), syllabus timeline, instructor credentials, and instant enrollment.
5. **Instructors & Mentors (`/instructors`):** Detailed mentor profiles, skill badges, and student ratings.
6. **Notice Board & Blog (`/notices` & `/blog`):** Academic notices with file downloads (PDF/DOC) and SEO-optimized technical blog posts.
7. **Contact Us & Campus (`/contact`):** Lead-generation contact form, office address, hotline numbers, Google Maps integration, and social links.
8. **Legal Pages:** Terms of Service, Privacy Policy, and Student Earning & Withdrawal Rules.

---

### 2.2. Module 2: Live Class & Scheduling Management (Phase 1)
* **Schedule Engine:**
  * Categorized timetables (Spoken English, SEO, SMM, Web Tech).
  * Filter by Time (Today's Live, Upcoming This Week, Past Sessions).
* **Admin Dynamic Link Control:**
  * Instant backend input/update for Google Meet, Zoom, or custom live URLs.
  * One-click "Go Live" toggle button (`is_live: true/false`).
* **Live Class Card Experience:**
  * Real-time countdown timer to class start.
  * Pulsing red **"LIVE NOW"** radar badge when session is active.
  * Instant 1-Click "Join Google Meet" button (gated behind student authentication).
* **Resource & Lecture Archive:**
  * Post-class attachments: Google Drive spreadsheets, slide decks, homework prompts, and recorded session replay links.

---

### 2.3. Module 3: Student Micro-Job & SMM Task Engine (Phase 2)
* **Supported Task Categories:**
  1. **SMM Tasks:** Facebook Page Like/Follow, Group Post Share, YouTube Video Watch & Subscribe, Custom Comments.
  2. **SEO & Content Tasks:** Blog reading with client-side countdown timer (30-60s active tab stay), Do-Follow / No-Follow backlink creation, Social bookmarking.
  3. **Guest Posting:** Publishing outreach articles with live URL submission.
* **Task Lifecycle & Workflow:**
  * Admin creates task specifying title, category, reward amount (e.g., `৳ 5.00`), total slots (e.g., `100`), target URL, and detailed step instructions.
  * Student browses open jobs, accepts task, completes external action, and submits proof.
  * Proof submission requires: Proof link/text + Screenshot attachment (JPG/PNG, max 2MB).
  * Submission enters `Pending Verification` queue.
* **Admin / Moderator Review Center:**
  * Side-by-side modal preview of submitted screenshots and proof links.
  * Instant actions: **Approve** (auto-credits student wallet) or **Reject** (with required feedback reason).
* **Student Wallet & Payout System:**
  * Real-time balance breakdown: Available Balance, Pending Earnings, Total Paid Out.
  * Withdrawal Request Form: bKash, Nagad, Rocket, or Bank Transfer.
  * Configurable minimum withdrawal threshold (e.g., `৳ 100 BDT`).
  * Admin payout processing interface with Transaction ID (`TrxID`) logging.

---

## 3. Database Schema Blueprint (Complete MySQL Structure)

```sql
-- 1. Users Table (Multi-Role Authentication)
CREATE TABLE `users` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(255) NOT NULL,
  `email` VARCHAR(255) UNIQUE NOT NULL,
  `phone` VARCHAR(20) UNIQUE NOT NULL,
  `role` ENUM('admin', 'moderator', 'instructor', 'student') DEFAULT 'student',
  `avatar` VARCHAR(255) NULL,
  `password` VARCHAR(255) NOT NULL,
  `is_active` BOOLEAN DEFAULT TRUE,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL
);

-- 2. Courses Table
CREATE TABLE `courses` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) UNIQUE NOT NULL,
  `category` VARCHAR(100) NOT NULL,
  `instructor_id` BIGINT UNSIGNED NOT NULL,
  `thumbnail` VARCHAR(255) NULL,
  `short_description` TEXT NOT NULL,
  `full_curriculum` LONGTEXT NOT NULL,
  `duration_weeks` INT DEFAULT 8,
  `price` DECIMAL(10,2) DEFAULT 0.00,
  `is_featured` BOOLEAN DEFAULT FALSE,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL
);

-- 3. Live Classes Table
CREATE TABLE `live_classes` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `course_id` BIGINT UNSIGNED NULL,
  `title` VARCHAR(255) NOT NULL,
  `topic_outline` TEXT NOT NULL,
  `instructor_name` VARCHAR(255) NOT NULL,
  `meet_link` VARCHAR(500) NOT NULL,
  `start_at` DATETIME NOT NULL,
  `end_at` DATETIME NOT NULL,
  `is_live` BOOLEAN DEFAULT FALSE,
  `recording_url` VARCHAR(500) NULL,
  `resource_links` JSON NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL
);

-- 4. Micro Jobs Table
CREATE TABLE `micro_jobs` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `category` ENUM('smm', 'seo', 'blog_read', 'guest_post', 'other') NOT NULL,
  `reward_amount` DECIMAL(8,2) NOT NULL,
  `total_slots` INT NOT NULL,
  `completed_slots` INT DEFAULT 0,
  `instructions` LONGTEXT NOT NULL,
  `target_url` VARCHAR(500) NOT NULL,
  `timer_seconds` INT DEFAULT 0,
  `status` ENUM('active', 'paused', 'completed') DEFAULT 'active',
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL
);

-- 5. Job Submissions Table
CREATE TABLE `job_submissions` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `job_id` BIGINT UNSIGNED NOT NULL,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `proof_text` TEXT NULL,
  `screenshot_path` VARCHAR(255) NOT NULL,
  `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  `admin_feedback` TEXT NULL,
  `reviewed_by` BIGINT UNSIGNED NULL,
  `reviewed_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL
);

-- 6. Wallets Table
CREATE TABLE `wallets` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED UNIQUE NOT NULL,
  `balance` DECIMAL(10,2) DEFAULT 0.00,
  `pending_balance` DECIMAL(10,2) DEFAULT 0.00,
  `total_withdrawn` DECIMAL(10,2) DEFAULT 0.00,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL
);

-- 7. Wallet Transactions Table
CREATE TABLE `wallet_transactions` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `wallet_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `type` ENUM('credit', 'debit') NOT NULL,
  `description` VARCHAR(255) NOT NULL,
  `reference_id` VARCHAR(100) NULL,
  `created_at` TIMESTAMP NULL
);

-- 8. Payout Requests Table
CREATE TABLE `payout_requests` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `user_id` BIGINT UNSIGNED NOT NULL,
  `amount` DECIMAL(10,2) NOT NULL,
  `payment_method` ENUM('bkash', 'nagad', 'rocket', 'bank') NOT NULL,
  `account_number` VARCHAR(50) NOT NULL,
  `account_type` ENUM('personal', 'agent') DEFAULT 'personal',
  `status` ENUM('pending', 'approved', 'rejected') DEFAULT 'pending',
  `trx_id` VARCHAR(100) NULL,
  `processed_at` TIMESTAMP NULL,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL
);

-- 9. Notices Table
CREATE TABLE `notices` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `title` VARCHAR(255) NOT NULL,
  `slug` VARCHAR(255) UNIQUE NOT NULL,
  `content` LONGTEXT NOT NULL,
  `attachment_url` VARCHAR(255) NULL,
  `is_pinned` BOOLEAN DEFAULT FALSE,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL
);

-- 10. Student Testimonials Table
CREATE TABLE `testimonials` (
  `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
  `student_name` VARCHAR(255) NOT NULL,
  `course_name` VARCHAR(255) NOT NULL,
  `student_photo` VARCHAR(255) NULL,
  `review_text` TEXT NOT NULL,
  `video_url` VARCHAR(500) NULL,
  `rating` INT DEFAULT 5,
  `is_featured` BOOLEAN DEFAULT TRUE,
  `created_at` TIMESTAMP NULL,
  `updated_at` TIMESTAMP NULL
);
```

---

## 4. Anti-Fraud & Security Hardening
1. **Multi-Account Prevention:** Device fingerprinting & IP velocity checks to prevent automated task farming.
2. **One Submission Per Task Rule:** Database-enforced unique constraints (`UNIQUE KEY (job_id, user_id)`).
3. **Timer Validation:** Backend-verified session timestamps for blog reading tasks to ensure the minimum stay duration was met.
4. **File Upload Security:** Server-side MIME validation (only `image/jpeg`, `image/png`, `image/webp`), sanitized file naming, and auto-compression to reduce storage load.
5. **CSRF & Rate Limiting:** Applied to all task submissions and payout requests (`throttle:10,1`).

---

## 5. Timeline, Milestones & Financials
* **Total Project Package:** ৳ 16,000 BDT
* **Advance Payment:** ৳ 5,000 BDT (Project Initiation)
* **Remaining Due Balance:** ৳ 11,000 BDT (Upon Final Delivery)
* **Milestone Schedule:**
  * **Phase 1 Delivery (Aug 28, 2026):** Full Institutional UI, Course & Live Class Scheduling with Google Meet integration.
  * **Phase 2 Delivery (Sept 03, 2026):** Micro-Job Engine, Proof Verification Portal, Wallet & bKash/Nagad Payout System.
* **Support & Maintenance:** 3 Months full technical maintenance and bug-fixing warranty included.