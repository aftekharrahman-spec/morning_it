# 🚀 Morning-IT — Hostinger GitHub Actions CI/CD অটোমেশন ও রোলব্যাক গাইড

এই ডকুমেন্টে বিস্তারিত বলা হয়েছে কিভাবে আপনার GitHub রিপোজিটরি (`aftekharrahman-spec/morning_it`) থেকে কোড পুশ করলেই **Hostinger Production Server** (`https://morningit.org`)-এ স্বয়ংক্রিয়ভাবে ডিপ্লয় হবে, ডাটাবেজ মাইগ্রেশন সম্পন্ন হবে এবং কোনো ত্রুটি হলে স্বয়ংক্রিয়ভাবে পূর্বের স্টেবল ভার্সনে রোলব্যাক হয়ে যাবে।

---

## 🌟 এই CI/CD পাইপলাইনের প্রধান বৈশিষ্ট্যসমূহ:

1. **অটোমেটিক ডিপ্লয়মেন্ট (Auto Deployment on Push):**
   - আপনি যখনই `main` ব্রাঞ্চে `git push` করবেন, সঙ্গে সঙ্গে GitHub Actions পাইপলাইন সচল হয়ে যাবে এবং Hostinger-এ লেটেস্ট কোড আপডেট করে দেবে।
2. **অটোমেটিক ডাটাবেজ মাইগ্রেশন (Safe Database Migration):**
   - নতুন কোনো টেবিল বা কলাম (যেমন: `blog_categories`, `published_at`) অ্যাড হলে ডিপ্লয়মেন্ট স্ক্রিপ্ট স্বয়ংক্রিয়ভাবে `php artisan migrate --force` কমান্ড দিয়ে সার্ভার ডাটাবেজ আপডেট করবে।
3. **স্মার্ট অটো-রোলব্যাক (Auto-Rollback on Error):**
   - যদি ডিপ্লয়মেন্ট চলাকালীন কোনো ধাপে এরর আসে (যেমন: মাইগ্রেশন ফেইল হওয়া, সিনট্যাক্স এরর, বা সাইট ক্র্যাশ করা), সিস্টেম সাথে সাথে:
     - নতুন মাইগ্রেশনগুলো রোলব্যাক করবে (`php artisan migrate:rollback --step=1`)।
     - কোডকে আগের স্টেবল কমিটে রিসেট করবে (`git reset --hard $PREV_COMMIT`)।
     - ক্যাশ ফাইল ক্লিন করবে এবং সাইটকে Maintenance Mode থেকে বের করে লাইভ রাখবে।
4. **গিটহাবে সরাসরি এরর লগ প্রদর্শন (Error Reporting in GitHub):**
   - ঠিক কোন লাইনে বা কেন এরর হয়েছে, তার বিস্তারিত স্ট্যাক ট্রেস এবং `storage/logs/laravel.log`-এর সাম্প্রতিক এরর সরাসরি GitHub Actions কনসোলে লাল রঙে হাইলাইট হয়ে ফুটে উঠবে।
5. **১-ক্লিক ম্যানুয়াল রোলব্যাক (1-Click Emergency Rollback):**
   - গিটহাবের **Actions** ট্যাব থেকে যেকোনো সময় মাত্র ১-ক্লিকে যেকোনো পূর্ববর্তী কমিট বা ভার্সনে সাইট ফিরিয়ে নেওয়ার ব্যবস্থা রয়েছে।

---

## 🛠️ সেটআপ নির্দেশিকা (মাত্র ৩টি সহজ ধাপ)

### ধাপ ১: Hostinger hPanel থেকে SSH অ্যাক্সেস চালু করা
1. আপনার **Hostinger hPanel**-এ লগইন করুন।
2. সার্চ বারে লিখুন **SSH Access** (অথবা বামপাশের মেনু থেকে **Advanced** > **SSH Access**-এ যান)।
3. যদি SSH Status **Disabled** থাকে, তবে **Enable** বাটনে ক্লিক করুন।
4. সেখানে নিচের তথ্যগুলো দেখতে পাবেন, সেগুলো নোট করুন:
   - **SSH IP / Host:** (যেমন: আপনার সার্ভার আইপি অথবা `ssh.hostinger.com`)
   - **SSH Port:** সাধারণত `65002` (বা `22`)
   - **SSH Username:** (যেমন: `u388444897`)
   - **SSH Password:** (যদি জানা না থাকে, তবে নিচেই থাকা "Change Password" অপশন থেকে একটি শক্তিশালী পাসওয়ার্ড সেট করে নিন)।

---

### ধাপ ২: GitHub Repository Secrets যোগ করা
আপনার গিটহাব রিপোজিটরির সেটিংস থেকে Hostinger-এর কানেকশন সিক্রেটগুলো সেভ করতে হবে:

1. ব্রাউজারে আপনার গিটহাব রিপোজিটরিতে যান:
   👉 **`https://github.com/aftekharrahman-spec/morning_it`**
2. উপরে থাকা মেনু থেকে **Settings** ট্যাবে ক্লিক করুন।
3. বামপাশের মেনু থেকে **Secrets and variables** > **Actions**-এ ক্লিক করুন।
4. **New repository secret** বাটনে ক্লিক করে নিচের সিক্রেটগুলো একটি একটি করে যোগ করুন:

| Secret Name | মান (Value) | উদাহরণ |
| :--- | :--- | :--- |
| `HOSTINGER_SSH_HOST` | Hostinger SSH Host বা Server IP | `195.35.x.x` অথবা `ssh.hostinger.com` |
| `HOSTINGER_SSH_PORT` | Hostinger SSH Port | `65002` |
| `HOSTINGER_SSH_USER` | Hostinger SSH Username | `u388444897` |
| `HOSTINGER_SSH_PASSWORD` | আপনার Hostinger SSH পাসওয়ার্ড | `আপনার_পাসওয়ার্ড` |
| `HOSTINGER_TARGET_DIR` | সার্ভারে প্রজেক্টের রুট ডিরেক্টরি | `domains/morningit.org/public_html` |

*(বি.দ্র: আপনি চাইলে পাসওয়ার্ডের পরিবর্তে SSH Private Key-ও `HOSTINGER_SSH_KEY` সিক্রেটে ব্যবহার করতে পারেন।)*

---

### ধাপ ৩: গিটহাবে পুশ করে টেস্ট করা
এখন লোকাল থেকে নতুন কোড বা ডিপ্লয়মেন্ট স্ক্রিপ্ট গিটহাবে পুশ করুন:
```bash
git add .
git commit -m "ci: setup automated hostinger deployment pipeline with auto-rollback"
git push origin main
```

পুশ করার সাথে সাথে:
1. আপনার গিটহাব রিপোজিটরির **Actions** ট্যাবে যান:
   👉 `https://github.com/aftekharrahman-spec/morning_it/actions`
2. দেখতে পাবেন **🚀 Hostinger Production Auto-Deploy** ওয়ার্কফ্লোটি চালু হয়ে গেছে।
3. এটিতে ক্লিক করলে রিয়েল-টাইম কনসোলে প্রতিটি স্টেপ (Maintenance Mode, Git Pull, Composer, Migration, Cache Optimization, Health Check) সুন্দরভাবে দেখতে পাবেন!

---

## 🔄 যেকোনো সময় ১-ক্লিকে ম্যানুয়াল রোলব্যাক করার নিয়ম

যদি কখনো আপডেটের পর আপনি নিজে থেকে পূর্বের কোনো ভার্সনে ফিরে যেতে চান:
1. গিটহাব রিপোজিটরির **Actions** ট্যাবে যান।
2. বামপাশের তালিকা থেকে **🔄 1-Click Hostinger Rollback Engine** সিলেক্ট করুন।
3. ডানপাশে থাকা **Run workflow** বাটনে ক্লিক করুন।
4. আপনার প্রয়োজনীয় অপশন সিলেক্ট করুন:
   - **Target Commit:** `HEAD~1` (আগের কমিট) অথবা নির্দিষ্ট কোনো কমিট হ্যাশ (যেমন: `1609891`)।
   - **Rollback Migrations:** ডাটাবেজ টেবিলও আগের অবস্থায় নিতে চাইলে চেকবক্সে টিক দিন।
5. **Run workflow**-এ ক্লিক করলেই Hostinger-এ সাইট তৎক্ষণাৎ পূর্বের স্টেবল ভার্সনে চলে যাবে!

---

## 🛡️ ডাটা ও ফাইল সুরক্ষার নিশ্চয়তা
- সার্ভারে থাকা লাইভ `.env` ফাইল কখনো ওভাররাইট হবে না (`.env.pre_deploy_backup` স্বয়ংক্রিয় ব্যাকআপ ব্যবস্থা যুক্ত রয়েছে)।
- ব্যবহারকারীদের আপলোড করা ছবি ও ডকুমেন্টস (`public/uploads/` এবং `storage/app/public/`) সম্পূর্ণ নিরাপদ ও অবিকৃত থাকবে।
- ডিপ্লয়মেন্টের মাত্র কয়েক সেকেন্ডের জন্য Laravel Maintenance Mode কার্যকর থাকবে, যাতে গ্রাহকরা ডাটাবেজ আপগ্রেডের সময় কোনো 500 ইন্টারনাল এরর না দেখে।
