# Frontend UI/UX, Design System & Animation Specification — Morning-IT

## 1. Aesthetic Concept & Art Direction (Reference Analysis)
* **Design Philosophy:** Clean, creative SaaS visual style blending modern typography, playful hand-drawn SVG doodles (arrows, sparks, stamps), pill/arch image masks, floating live stats cards, and glowing radial ambient backdrops.
* **Brand Harmony:** Infuses Morning-IT's signature **Sunrise Orange (`#F37021`)** and **Golden Amber (`#FFAA33`)** accents onto an ultra-clean white canvas (with full dark mode compatibility).

---

## 2. Global Component Style Guide

### 2.1. Hero Section Architecture
* **Top Pill Tag:**
  * Background: `rgba(243, 112, 33, 0.1)` with 1px border `rgba(243, 112, 33, 0.25)`.
  * Text: `🔥 #1 IT Training & Micro-Earning Platform in Bangladesh` in bold Sunrise Orange.
* **Main Headline:**
  * High-contrast bold typography (`Outfit`, `800 Extra-Bold`).
  * Text Highlight Effect: Key phrase (`"Digital Marketing Solutions"`, `"Start Micro-Earning"`) decorated with a handwritten SVG sunrise curve underline or background brush stroke.
* **Floating Floating UI Chips & Stat Badges:**
  * **Top Left Floating Card:** Small avatar circle + *"⭐ 100% Practical Mentorship"* + curved doodle arrow pointing to the hero banner.
  * **Bottom Left Floating Card:** Glassmorphic mini-chart widget showing live micro-job earnings (e.g., `৳২৫,৪০০+ Paid Today`).
  * **Top Right Floating Icon:** Hand-drawn doodle megaphone/sparkle icon with badge *"🔥 Live Class Today"*.
* **Hero Image Masking:**
  * Central instructor/student subject framed with a soft circular radial gradient (`--morning-gradient-glow`) and an arched mask cut.

---

### 2.2. Button Styles & Interactive States
* **Primary Action Button:**
  ```css
  background: linear-gradient(135deg, #F37021 0%, #FFAA33 100%);
  color: #FFFFFF;
  font-weight: 600;
  border-radius: 9999px; /* Pill Shape */
  padding: 14px 32px;
  box-shadow: 0 8px 20px -4px rgba(243, 112, 33, 0.4);
  transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  ```
  * *Hover State:* Slight upward lift (`translateY(-2px)`) + intensified glow shadow.
* **Secondary Outline Button:**
  * Transparent background, 1.5px solid `#F37021`, Sunrise Orange text, pill radius.
* **Live Class Join Button:**
  * High-visibility pulsing badge (`animate-pulse`) with Google Meet video camera icon.

---

### 2.3. Image Framing & Decorative Accents
* **Arch & Pill Image Cuts:** Images are styled with CSS `border-radius: 120px 120px 24px 24px` or full oval pills to match the reference look.
* **Rotating Circular Stamp:** An SVG circular text stamp (`"LEARN • PRACTICE • EARN • REPEAT • "`) that slowly rotates 360 degrees infinitely (`animation: spin 18s linear infinite`).
* **Hand-Drawn Doodle SVG Assets:**
  * Curved directional arrows linking text blocks to stats widgets.
  * 4-point sparkle stars (`✦`) in golden amber placed strategically near headings.

---

## 3. Detailed Page Breakdown & Wireframe Structure

### 3.1. Header & Navigation (`Navbar`)
* **Left:** Morning-IT Sunrise Monogram + Brand Wordmark.
* **Center:** Nav Links with active indicator line (Home, About Us, Courses, Live Class, Micro-Jobs, Our Students, Notices, Contact).
* **Right:**
  * Dynamic "Live Class" quick-join button with pulsing red badge.
  * "Student Portal / Login" pill button.

### 3.2. Home Page (`/`) Section Hierarchy
1. **Hero Section:** SaaS aesthetic with floating stat chips, arched image mask, and dual CTA buttons.
2. **Live Class Alert Bar:** Horizontal ticker announcing ongoing sessions and immediate Google Meet links.
3. **About Section (Reference Layout):** Dual arch-framed images, rotating text badge, and core mission overview.
4. **Featured Courses Grid:** 4-column cards with course category badge, duration, mentor photo, and "Enroll Now" trigger.
5. **How Micro-Earning Works (Interactive 3-Step Flow):**
   * *Step 1:* Choose a Task (SMM, SEO, Blog Read).
   * *Step 2:* Submit Screenshot & URL Proof.
   * *Step 3:* Instant Approval & Wallet Credit via bKash/Nagad.
6. **Live Earning Activity Feed:** Recent micro-task completion marquee (e.g., *"Karim completed YouTube Task — ৳ 5.00 credited"*).
7. **Mentors Showcase:** Circular trainer portraits with expertise badges and social links.
8. **Student Testimonials & Video Reviews:** Slider with quote bubbles, star ratings, and video popups.
9. **FAQ & Community Section:** Clean accordion with links to join Morning-IT Telegram & WhatsApp groups.

### 3.3. About Us (`/about-us`)
* **Mission & Vision Statement:** Clean cards with gold gradient icons.
* **The Story of Morning-IT:** Timeline of institution milestones and growth.
* **Founder & Executive Desk:** Leadership photo with inspiring quote (*"IT'S NOT OVER TILL IT'S OVER"*).
* **Campus & Learning Culture:** Visual photo grid of classroom and online sessions.

### 3.4. About Our Students (`/our-students`)
* **Success Story Wall:** Filterable cards of students who graduated and secured freelancing clients.
* **Micro-Job Weekly Leaderboard:** Top 10 student earners with gamified ranking medals (🥇 Gold, 🥈 Silver, 🥉 Bronze).
* **Student Project Portfolios:** Live links and case studies of projects built during training.

### 3.5. Live Class Schedule Hub (`/live-classes`)
* **Daily / Weekly Calendar Tabs:** Switch between Spoken English, SMM, SEO, and Web Tech.
* **Class Card Structure:**
  * Subject & Topic Title.
  * Instructor Name & Avatar.
  * Scheduled Time & Countdown Clock.
  * Status Badge: `UPCOMING` (Gray), `STARTING SOON` (Amber), `LIVE NOW` (Pulsing Red).
  * 1-Click "Join Google Meet" action button (Directly opens Meet room).
* **Class Resource Downloads:** Tab for slides, homework sheets, and class recordings.

### 3.6. Student Micro-Job Portal (`/micro-jobs` — Authenticated)
* **Job Filter Bar:** All, SMM (Like/Follow), SEO (Blog Read/Backlink), Guest Post.
* **Task Card:** Reward amount (৳), available quota vs completed slots, estimated completion time.
* **Proof Modal / Drawer:** Step-by-step instructions, target link, text proof box, drag-and-drop screenshot uploader.
* **Student Wallet Widget:** Available Balance, Pending Verification, Total Withdrawn, and 1-Click "Request Payout" (bKash/Nagad/Rocket).

### 3.7. Notice Board & Blog (`/notices` & `/blog`)
* **Notice Feed:** Pinned administrative announcements, exam schedules, and holiday calendars.
* **Blog Engine:** Categorized tutorials, English speaking tips, SEO strategies, and freelancing advice.

### 3.8. Contact Us & Campus (`/contact`)
* **Interactive Contact Form:** Name, email, phone number, subject, message with anti-spam check.
* **Campus Info Block:** Physical address, official email, support telephone, and working hours.
* **Google Maps Integration:** Full-width interactive map embed.