# Morning-IT — Official Brand Identity & Style Guidelines

## 1. Brand Essence & Foundation
* **Brand Name:** Morning-IT (Morning IT Training & Skill Development Center)
* **Registered Entity:** Morning-IT®
* **Official Slogan / Tagline:** *"IT'S NOT OVER TILL IT'S OVER"*
* **Brand Archetype:** The Empowerer & The Innovator (Practical, Energetic, Youth-Centric, Results-Driven)
* **Mission:** Bridging the gap between skill acquisition and instant financial self-reliance by combining expert-led live classes with practical micro-job opportunities.
* **Core Pillars:**
  1. *Real-Time Mentorship:* Live interactive classes with industry practitioners.
  2. *Learn-to-Earn Ecosystem:* Immediate monetization of acquired skills via micro-tasks.
  3. *Unstoppable Resilience:* Inspired by our motto (*"It's not over till it's over"*), driving students to persist until mastery.

---

## 2. Logo System & Visual Assets
* **Logomark Anatomy:**
  * Architectural letterform merging **'M'** and **'IT'** with sharp, modern 45-degree geometric cuts.
  * An integrated **Rising Sun (Sunburst)** at the upper crest of the 'M', symbolizing the dawn of opportunity and new beginnings.
  * Lower-right registered trademark symbol: `®`.
* **Lockups & Orientations:**
  * **Primary Horizontal Lockup:** Emblem on the left + customized "Morning-IT" display typography with the uppercase tagline beneath.
  * **Stacked / Vertical Lockup:** Centered 'M' Sunburst emblem over "Morning-IT".
  * **App Icon / Monogram:** Standalone 'M' Sunburst mark on rounded square container.
* **Color Variations:**
  * **Dark Mode (Default & High-Tech):** Gradient Sunrise Orange to Gold on rich pitch black (`#0A0B0E`) background with pure white typography.
  * **Light Mode (Clean Creative):** Radiant Sunrise Orange monogram on white / off-white (`#FFFFFF` / `#F8FAFC`) background with dark charcoal typography (`#0F172A`).
  * **Monochrome:** Pure white (on dark backgrounds) and solid black (for official letterheads/invoices).
* **Clearspace & Sizing Rules:**
  * Clearspace margin on all four sides must equal at least 50% of the Sunburst icon's height.
  * Minimum digital display height: `36px` for navigation bar, `16x16px` & `32x32px` for browser favicon, `512x512px` for PWA / App icon.

---

## 3. Color Palette & UI Gradient Systems

### 3.1. Primary Brand Colors
| Color Name | HEX Code | RGB | HSL | Usage |
|---|---|---|---|---|
| **Sunrise Orange (Primary)** | `#F37021` | `rgb(243, 112, 33)` | `23°, 90%, 54%` | Primary buttons, brand accents, glowing badges |
| **Golden Amber (Highlight)** | `#FFAA33` | `rgb(255, 170, 51)` | `35°, 100%, 60%` | Gradient stop, hover highlights, active tab line |
| **Sunburst Warm Yellow** | `#FDB813` | `rgb(253, 184, 19)` | `42°, 98%, 53%` | Rating stars, spark doodle icons, special badges |

### 3.2. Background & Surface Palette (Dark & Light Hybrid Support)
| Tone | HEX Code | RGB | Application |
|---|---|---|---|
| **Deep Space Black (Dark UI Canvas)** | `#0B0C10` | `rgb(11, 12, 16)` | Dark mode body background |
| **Surface Dark Slate** | `#141721` | `rgb(20, 23, 33)` | Dark mode card containers & modals |
| **Border Dark Subtle** | `#222738` | `rgb(34, 39, 56)` | Dark mode dividers & stroke borders |
| **Pure White (Light Canvas)** | `#FFFFFF` | `rgb(255, 255, 255)` | Light mode body background & dark text contrast |
| **Soft Pearl Off-White** | `#F8FAFC` | `rgb(248, 250, 252)` | Light mode card backgrounds |
| **Border Light Subtle** | `#E2E8F0` | `rgb(226, 232, 240)` | Light mode card borders |

### 3.3. Typography Colors
| Tone | HEX Code | Usage |
|---|---|---|
| **Headings Dark Theme** | `#FFFFFF` | Primary headlines in dark mode |
| **Body Muted Dark Theme** | `#94A3B8` | Subtext, instructions, meta info in dark mode |
| **Headings Light Theme** | `#0F172A` | Primary headlines in light mode |
| **Body Muted Light Theme** | `#475569` | Subtext, paragraphs in light mode |

### 3.4. Semantic & Functional Status Colors
| State | HEX Code | Application |
|---|---|---|
| **Live Pulse (Active Class)** | `#E11D48` | Pulsing indicator for active Google Meet / Zoom sessions |
| **Success (Verified / Paid)** | `#10B981` | Approved micro-tasks, successful bKash/Nagad withdrawals |
| **Pending (Under Review)** | `#F59E0B` | Submitted task proofs awaiting admin review |
| **Rejected / Error** | `#EF4444` | Rejected task proof submission, form validation errors |
| **Info / Notice** | `#3B82F6` | Academic announcements, batch schedule notices |

### 3.5. CSS Design Variables
```css
:root {
  --morning-primary: #F37021;
  --morning-amber: #FFAA33;
  --morning-yellow: #FDB813;
  --morning-dark-bg: #0B0C10;
  --morning-dark-surface: #141721;
  --morning-border-dark: #222738;
  
  --morning-gradient-primary: linear-gradient(135deg, #F37021 0%, #FFAA33 100%);
  --morning-gradient-glow: radial-gradient(circle, rgba(243, 112, 33, 0.18) 0%, rgba(243, 112, 33, 0) 70%);
  --morning-shadow-glow: 0 10px 25px -5px rgba(243, 112, 33, 0.3);
  --morning-glass-bg: rgba(20, 23, 33, 0.75);
  --morning-glass-border: rgba(255, 255, 255, 0.08);
}
```

---

## 4. Typography Hierarchy
* **Primary Display & Headings:** `Outfit` or `Poppins` (Google Fonts)
  * Font Weights: `600 Semi-Bold`, `700 Bold`, `800 Extra-Bold`
  * Characteristics: Clean geometric curves, high visual impact, pairs seamlessly with tech-oriented UI.
* **Body & User Interface:** `Plus Jakarta Sans` or `Inter` (Google Fonts)
  * Font Weights: `400 Regular`, `500 Medium`, `600 Semi-Bold`
  * Characteristics: Balanced letter-spacing, open counters, exceptional readability on mobile displays.
* **Monospace / Numerics (Wallet & Transactions):** `JetBrains Mono` or `Fira Code`
  * Applied to: Payout amounts (e.g., `৳ ১,২৫০.০০`), Transaction IDs (`TrxID: 9X7F4K2`), countdown timers.

---

## 5. Visual Voice, Tone & Imagery
* **Tone of Voice:** Inspiring, straightforward, practical, transparent, encouraging.
* **Imagery Style:**
  * High-quality real photos of engaged learners, instructors, and laptops.
  * Images enclosed in **Pill/Arch-shaped geometric masks** with warm radial background glows.
  * Floating vector doodle stamps (Arrows, Stars, Underline swooshes) in vibrant `#FFAA33` and `#F37021`.