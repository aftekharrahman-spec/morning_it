-- ========================================================
-- Morning-IT / Mitlance Production Database Dump
-- Target: MySQL 5.7+ / 8.0+ / MariaDB 10.3+
-- Generated: 2026-09-19 01:12:15
-- Automatically reverse-engineered from active SQLite schema
-- ========================================================

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+06:00";
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------
-- Structure for table `migrations`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `migrations`;
CREATE TABLE `migrations` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `migration` varchar(255) NOT NULL,
  `batch` int(11) NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `migrations` (30 rows)

INSERT INTO `migrations` (`id`, `migration`, `batch`) VALUES
('1', '2026_01_01_000001_create_users_table', '1'),
('2', '2026_01_01_000002_create_courses_table', '1'),
('3', '2026_01_01_000003_create_live_classes_table', '1'),
('4', '2026_01_01_000004_create_micro_jobs_table', '1'),
('5', '2026_01_01_000005_create_job_submissions_table', '1'),
('6', '2026_01_01_000006_create_wallets_table', '1'),
('7', '2026_01_01_000007_create_wallet_transactions_table', '1'),
('8', '2026_01_01_000008_create_payout_requests_table', '1'),
('9', '2026_01_01_000009_create_notices_table', '1'),
('10', '2026_01_01_000010_create_testimonials_table', '1'),
('11', '2026_01_01_000011_create_enrollments_table', '1'),
('12', '2026_01_01_000012_create_site_settings_table', '1'),
('13', '2026_01_01_000013_create_support_tickets_table', '1'),
('14', '2026_01_01_000014_create_expenses_table', '1'),
('15', '2026_01_01_000015_update_users_role_column', '1'),
('16', '2026_01_01_000016_add_whatsapp_to_users_table', '1'),
('17', '2026_01_01_000017_create_invoices_table', '1'),
('18', '2026_01_01_000018_update_micro_jobs_and_submissions_table', '1'),
('19', '2026_01_01_000019_add_advanced_micro_job_features', '1'),
('20', '2026_01_01_000020_create_newsletter_tables', '2'),
('21', '2026_09_01_000001_create_seminars_table', '3'),
('22', '2026_09_01_000002_add_proof_type_to_micro_jobs_table', '4'),
('23', '2026_09_18_000001_add_is_approved_to_users_table', '5'),
('24', '2026_09_18_000002_create_blog_posts_table', '6'),
('25', '2026_09_18_000003_create_affiliate_system_tables', '7'),
('26', '2026_09_18_000004_add_course_commissions_and_click_tracking', '8'),
('27', '2026_09_18_000005_add_approval_status_to_courses_table', '9'),
('28', '2026_09_19_000001_create_service_orders_table', '10'),
('29', '2026_09_19_000002_create_service_order_messages_table', '10'),
('30', '2026_09_19_000003_create_agency_services_table', '11');

-- --------------------------------------------------------
-- Structure for table `users`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `users`;
CREATE TABLE `users` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `role` varchar(255) NOT NULL DEFAULT 'student',
  `avatar` varchar(255) DEFAULT NULL,
  `password` varchar(255) NOT NULL,
  `headline` varchar(255) DEFAULT NULL,
  `bio` longtext DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `remember_token` varchar(255) DEFAULT NULL,
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  `whatsapp` varchar(255) DEFAULT NULL,
  `is_approved` tinyint(1) NOT NULL DEFAULT '0',
  `affiliate_code` varchar(255) DEFAULT NULL,
  `referred_by` int(11) DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `users_affiliate_code_unique` (`affiliate_code`),
  UNIQUE KEY `users_phone_unique` (`phone`),
  UNIQUE KEY `users_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `users` (16 rows)

INSERT INTO `users` (`id`, `name`, `email`, `phone`, `role`, `avatar`, `password`, `headline`, `bio`, `is_active`, `remember_token`, `created_at`, `updated_at`, `whatsapp`, `is_approved`, `affiliate_code`, `referred_by`) VALUES
('1', 'Zakir Hossain', 'admin@morning-it.com', '01707240307', 'admin', '/uploads/avatars/avatar_1_1788269046.jpg', '$2y$12$8.MTjGSWpRX1wxqpAnXt2uNTP2Zn9qGrG60fPGjd66p1OY5pDiSh2', 'Founder & Lead Tech Director, Morning-IT (Chapainawabganj)', NULL, '1', 'jlyWyMDQuygbHOLce8ZAK59iKhilqq4ElmbLRx0K3ldsEiF66RiRt5eyLMvH', '2026-09-01 13:10:59', '2026-09-19 00:14:03', '01707240307', '1', 'MIT0001V8H', NULL),
('2', 'Engr. Mahfuzur Rahman & Mentor Panel', 'mentor.panel@morning-it.com', '+880 1799-887766', 'instructor', NULL, '$2y$12$mZ9HPLOo.kdEJ0y3rfts0.ws7Bu5k6PCgl9rJ/SnAvZqEEKw7mDle', 'Chief Technology Officer & Lead Freelancing Strategist', 'Senior Mentor Board at Morning-IT combining 10+ years of full-stack design, marketing, audio/video production, and marketplace mastery.', '1', NULL, '2026-09-01 13:10:59', '2026-09-01 13:10:59', NULL, '1', 'MIT0002AY1', NULL),
('3', 'Mahmudul Hasan', 'student@morning-it.com', '+880 1811-998877', 'student', 'https://api.dicebear.com/7.x/avataaars/svg?seed=Alex&backgroundColor=b6e3f4', '$2y$12$2.HC7HI192wFvw2IXuGyouNdSZn2DBFomwc0SHZfPQvSa7yTHPsd.', 'All In One Freelancing Trainee @ Morning-IT', 'Enrolled student at Morning-IT Chapainawabganj center, practicing live client projects and building international portfolio.', '1', NULL, '2026-09-01 13:10:59', '2026-09-18 22:20:00', NULL, '1', 'MIT0003NXZ', NULL),
('4', 'Farhana Akther', 'farhana.chapai@gmail.com', '+880 1912-334455', 'student', NULL, '$2y$12$YjDHeBxamSnvKWHu.mRDluBm26tskGvzNUVJ8NbLqYNm72MFGl3nK', 'All In One Freelancer & Designer', 'Morning-IT student running live graphic and marketing campaigns.', '1', NULL, '2026-09-01 13:10:59', '2026-09-18 23:00:48', NULL, '1', 'MIT0004HZQ', '4'),
('5', 'Morning-IT Super Admin', 'mitlanceorg@gmail.com', '+8801707240307', 'superadmin', NULL, '$2y$12$3069hyNNB6nNcC73UJmAmO9ngnjDKFMj4PJUCPlqt8nhXIWQVshAK', NULL, NULL, '1', NULL, '2026-09-01 21:02:48', '2026-09-01 21:44:39', '+8801707240307', '1', 'MIT0005GGK', NULL),
('6', 'Senior Test Student', 'gating_test_6aab9e3e4e31a@example.com', '+8801789978943', 'student', NULL, '$2y$12$idXF7sNgPKu5x0XTL4J7K.M7mtZusHk2KCf/skXZZKJiDi8kQnv4i', NULL, NULL, '1', NULL, '2026-09-17 14:01:02', '2026-09-17 14:01:02', '+8801789978943', '1', 'MIT0006R26', NULL),
('7', 'Senior Test Student', 'gating_test_6aab9e4c36ba5@example.com', '+8801790820669', 'student', NULL, '$2y$12$Cg1XS9ng4zumQw2E9Vsie.t7fTecVe5DI9CzY4b7OJWdWH00BChUe', NULL, NULL, '1', NULL, '2026-09-17 14:01:16', '2026-09-17 14:01:16', '+8801790820669', '1', 'MIT0007CMG', NULL),
('13', 'Tanvir Affiliate Pro', 'test_affiliate_agent@morningit.org', '+8801799887766', 'student', NULL, '$2y$12$/KP5B2HfRTEl/7rtektLvO4V8EZvlfjZYD.Bh8RrgGoZhZ5eDsu6q', NULL, NULL, '1', NULL, '2026-09-18 22:15:15', '2026-09-18 22:15:15', NULL, '1', 'MIT0013SV5', NULL),
('14', 'Shohel Rana Student', 'student_referred_6aad6393777e7@gmail.com', '+8801812306368', 'student', NULL, '$2y$12$SE/BSLwg48nwclBSoKwV3.a0.tkf13ZJHND0laTKJ65ryEfPmT0Y2', NULL, NULL, '1', NULL, '2026-09-18 22:15:15', '2026-09-18 22:15:15', NULL, '0', NULL, '13'),
('15', 'Shohel Rana Student', 'student_referred_6aad63a2c5990@gmail.com', '+8801812892921', 'student', NULL, '$2y$12$e3EK.kSZauxgrsSSXRZ/W.JeBItID8DVeY4IHUbSaiySan7hiJHrO', NULL, NULL, '1', NULL, '2026-09-18 22:15:31', '2026-09-18 22:22:02', NULL, '1', NULL, '13'),
('16', 'Self Referrer Test', 'self_referrer_6aad66801ac72@morningit.org', '+8801999695571', 'student', NULL, '$2y$12$vRBTNmDFjpzAsTM9k3bQCOXhCeX8acuGg87HyKry49HJfopCfElAe', NULL, NULL, '1', NULL, '2026-09-18 22:27:44', '2026-09-18 22:27:44', NULL, '0', 'MIT0016QVK', '16'),
('17', 'Legit Affiliate', 'legit_affiliate_6aad66806aa3d@morningit.org', '+8801777408116', 'student', NULL, '$2y$12$tURdQzutp1pdakrZw4DbQuCSfS2cdRZ6/E48kz5.s1VLyJl.vt0aC', NULL, NULL, '1', NULL, '2026-09-18 22:27:44', '2026-09-18 22:27:44', NULL, '0', 'MIT0017JHY', NULL),
('18', 'Legit Student', 'legit_student_6aad6680a83a0@morningit.org', '+8801888567390', 'student', NULL, '$2y$12$l4TgTV6QO.J3lncwROnYiOYR7MB3gg/y/EQA2mWDsHDH0.To26.Mi', NULL, NULL, '1', NULL, '2026-09-18 22:27:44', '2026-09-18 22:27:44', NULL, '0', NULL, '17'),
('21', 'Engr. Shahriar Hossain', 'shahriar.test.instructor@morning-it.com', '+8801799112233', 'instructor', NULL, '$2y$12$.ZP/v8VUQgGS/Pa/DREUdORswB0r4HmkEloKVtPstanu4dqzIYgWq', 'Senior Full-Stack Laravel Developer & Cloud Architect', '10+ years professional experience building scalable SaaS applications and mentoring web developers.', '1', NULL, '2026-09-18 23:00:49', '2026-09-18 23:00:50', '+8801799112233', '1', 'MIT0021KP6', NULL),
('22', 'ToonTez', 'toontez2@gmail.com', '+8801714714714', 'instructor', NULL, '$2y$12$4B09B0vPXM7Oe41eGz2nlelU3dfDyVsnuNKyskHgq.CjycAUb2YRi', 'Titu', 'CSEffgjfhjgjgjghjgjhg jhvgvgvhgv gvghvgh', '1', 'X4dWel5EaZJJ4Pzi1uFFSkJdgCYDq29Er6GbIcrsR0NqF9YkF9uOtHRXrxCV', '2026-09-18 23:04:24', '2026-09-18 23:05:09', '+8801714714714', '1', 'MIT0022H8R', NULL),
('29', 'তানভীর আহমেদ (Tanvir Ahmed)', 'tanvir.client@example.com', '01711223344', 'client', NULL, '$2y$12$3u1aVo/N5gbS9JXb/mSluubcjlAWHztqe6zDhF0XHI3C.S47ITV9S', NULL, NULL, '1', NULL, '2026-09-19 00:32:17', '2026-09-19 00:32:17', '01711223344', '1', NULL, NULL);

-- --------------------------------------------------------
-- Structure for table `password_reset_tokens`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `password_reset_tokens`;
CREATE TABLE `password_reset_tokens` (
  `email` varchar(255),
  `token` varchar(255) NOT NULL,
  `created_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `password_reset_tokens` (1 rows)

INSERT INTO `password_reset_tokens` (`email`, `token`, `created_at`) VALUES
('farhana.chapai@gmail.com', 'YWUjaWcqGhqA4rTTVd1Rscxd4wWALzdVYZuKYj6z1F31yjj51KrM4slwNeGjtyeN', '2026-09-17 14:12:38');

-- --------------------------------------------------------
-- Structure for table `sessions`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `sessions`;
CREATE TABLE `sessions` (
  `id` varchar(255),
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `user_agent` longtext DEFAULT NULL,
  `payload` longtext NOT NULL,
  `last_activity` int(11) NOT NULL,
  PRIMARY KEY (`id`),
  KEY `sessions_last_activity_index` (`last_activity`),
  KEY `sessions_user_id_index` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Structure for table `courses`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `courses`;
CREATE TABLE `courses` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL,
  `instructor_id` bigint(20) UNSIGNED NOT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `short_description` longtext NOT NULL,
  `full_curriculum` longtext NOT NULL,
  `duration_weeks` int(11) NOT NULL DEFAULT '8',
  `price` decimal(10,2) NOT NULL DEFAULT '0',
  `discount_price` decimal(10,2) DEFAULT NULL,
  `badge` varchar(255) DEFAULT NULL,
  `total_lessons` int(11) NOT NULL DEFAULT '24',
  `total_students` int(11) NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  `affiliate_commission_type` varchar(255) NOT NULL DEFAULT 'percentage',
  `affiliate_commission_rate` decimal(10,2) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'approved',
  `admin_notes` longtext DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  PRIMARY KEY (`id`),
  UNIQUE KEY `courses_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `courses` (3 rows)

INSERT INTO `courses` (`id`, `title`, `slug`, `category`, `instructor_id`, `thumbnail`, `short_description`, `full_curriculum`, `duration_weeks`, `price`, `discount_price`, `badge`, `total_lessons`, `total_students`, `is_featured`, `created_at`, `updated_at`, `affiliate_commission_type`, `affiliate_commission_rate`, `status`, `admin_notes`, `is_published`) VALUES
('1', 'All In One Freelancing Course (অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স)', 'all-in-one-freelancing-course', 'All In One Freelancing Mastercourse', '2', 'images/course-graphic-design-3d.jpg', 'লোগো ডিজাইন, গ্রাফিক ও UI ডিজাইন, ডিজিটাল মার্কেটিং, কমার্শিয়াল ভিডিও এডিটিং, প্রফেশনাল ভয়েস ওভার এবং বেসিক ও স্পোকেন ইংলিশ—সবকিছু একটি সম্পূর্ণ কমপ্লিট অল-ইন-ওয়ান মাস্টারকোর্সে।', '[{\"title\":\"মডিউল ১: লোগো ডিজাইন ও ব্র্যান্ড আইডেন্টিটি (Logo Design & Brand Identity)\",\"topics\":[\"ভেক্টর আর্ট ও অ্যাডোবি ইলাস্ট্রেটর ফান্ডামেন্টালস\",\"লোগো টাইপোগ্রাফি, গ্রিড সিস্টেম ও জ্যামিতিক কনসেপ্ট মেকিং\",\"মডার্ন মিনিমালিস্ট, অ্যাবস্ট্রাক্ট ও লেটারমার্ক লোগো ডিজাইন\",\"ফুল ব্র্যান্ড আইডেন্টিটি কিট, স্টেশনারি ও মকআপ প্রেজেন্টেশন\",\"ক্লায়েন্ট ফাইল ডেলিভারি (AI, EPS, SVG, PNG) ও লাইসেন্সিং গাইড\"]},{\"title\":\"মডিউল ২: প্রফেশনাল গ্রাফিক ও UI\\/UX ডিজাইন (Graphic & UI\\/UX Design)\",\"topics\":[\"অ্যাডোবি ফটোশপ: প্রফেশনাল ফটো ম্যানিপুলেশন ও রিটাচিং\",\"সোশ্যাল মিডিয়া অ্যাড ক্রিয়েটিভস ও ক্যারোসেল ব্যানার ডিজাইন\",\"প্রিন্ট মিডিয়া ডিজাইন (ফ্লায়ার, ব্রোশার, বিলবোর্ড ও প্যাকেজিং)\",\"ফিগমা (Figma) দিয়ে আধুনিক মোবাইল অ্যাপ ও ওয়েব UI\\/UX ওয়্যারফ্রেমিং\",\"Behance ও Dribbble-এ আন্তর্জাতিক মানের পোর্টফোলিও সেটআপ\"]},{\"title\":\"মডিউল ৩: ডিজিটাল মার্কেটিং, SEO ও পেইড পারফরম্যান্স অ্যাডস (Digital Marketing & Ads)\",\"topics\":[\"কীওয়ার্ড রিসার্চ, সার্চ ইন্টেন্ট অ্যানালাইসিস ও কম্পিটিটর অডিট\",\"টেকনিক্যাল ও অন-পেজ এসইও (On-Page SEO) র‍্যাংকিং স্ট্র্যাটেজি\",\"মেটা অ্যাডস ম্যানেজার (Facebook\\/Instagram Ads, Pixel, Custom Audience Funnels)\",\"গুগল সার্চ ও ডিসপ্লে অ্যাডস ক্যাম্পেইন ম্যানেজমেন্ট\",\"লোকাল বিজনেস এসইও (Google Maps) ও লিড জেনারেশন অটোমেশন\"]},{\"title\":\"মডিউল ৪: কমার্শিয়াল ভিডিও এডিটিং ও মোশন গ্রাফিক্স (Video Editing & Motion Graphics)\",\"topics\":[\"অ্যাডোবি প্রিমিয়ার প্রো: টাইমলাইন কাটিং, স্টোরিটেলিং ও কালার গ্রেডিং\",\"হাই-রিটেনশন শর্ট-ফর্ম এডিটিং (YouTube Shorts, Instagram Reels, TikTok)\",\"অ্যাডোবি আফটার ইফেক্টস: মোশন টাইপোগ্রাফি, লোয়ার থার্ডস ও ইন্ট্রো-আউট্রো\",\"ভিজ্যুয়াল সাউন্ড ইফেক্টস, গ্রিনস্ক্রিন ক্রোমা কি ও ট্রানজিশন\",\"ইউটিউব ফুল ভিডিও এডিটিং ওয়ার্কফ্লো ও ক্লায়েন্ট শো-রিল\"]},{\"title\":\"মডিউল ৫: প্রফেশনাল ভয়েস ওভার ও অডিও ইঞ্জিনিয়ারিং (Voice Over & Audio Production)\",\"topics\":[\"ভয়েস মডুলেশন, ব্রিদিং কন্ট্রোল ও ডিকশন ট্রেইনিং\",\"অ্যাডোবি অডিশন: ব্যাকগ্রাউন্ড নয়েজ রিমুভাল ও ক্রিস্টাল ক্লিয়ার অডিও প্রসেসিং\",\"কমার্শিয়াল অ্যাড, কার্টুন, অডিওবুক ও ইউটিউব স্ক্রিপ্ট ডাবিং\",\"AI ভয়েস ও স্টুডিও কোয়ালিটি মাইক্রোফোন সেটআপ\",\"ভয়েসওভার মার্কেটপ্লেসে গিগ তৈরি ও অডিও স্যাম্পল প্রজেক্ট\"]},{\"title\":\"মডিউল ৬: বেসিক ও স্পোকেন ইংলিশ ফর ফ্রিল্যান্সিং (Basic English & Client Communication)\",\"topics\":[\"ফ্রিল্যান্সিংয়ের জন্য প্রয়োজনীয় বেসিক ও প্র্যাকটিক্যাল স্পোকেন ইংলিশ\",\"বিদেশি ক্লায়েন্টদের সাথে মেসেজিং, ইমেইল এটিকেট ও প্রপোজাল রাইটিং\",\"Zoom ও Google Meet-এ লাইভ ক্লায়েন্ট ইন্টারভিউ ও মিটিং প্র্যাকটিস\",\"প্রজেক্ট নেগোসিয়েশন, প্রাইসিং হ্যান্ডলিং ও অর্ডার কমপ্লিশন ট্যাক্টিকস\",\"ক্লায়েন্ট ফিডব্যাক ও ফাইভ-স্টার রিভিউ আদায়ের কমিউনিকেশন মেথড\"]},{\"title\":\"মডিউল ৭: আন্তর্জাতিক মার্কেটপ্লেস ও ডিরেক্ট ক্লায়েন্ট অ্যাকুইজিশন (Marketplace Mastery)\",\"topics\":[\"Upwork প্রফেশনাল প্রোফাইল ক্রিয়েশন ও হাই-কনভার্টিং কভার লেটার রাইটিং\",\"Fiverr অ্যাকাউন্ট সেটআপ, কীওয়ার্ড রিচ গিগ র‍্যাংকিং ও বায়ার রিকোয়েস্ট\",\"LinkedIn, Twitter ও Cold Email-এর মাধ্যমে সরাসরি বিদেশি ক্লায়েন্ট ধরা\",\"ব্যাংক অ্যাকাউন্ট, Payoneer ও লোকাল ব্যাংক পেমেন্ট উইথড্রয়াল\",\"টপ-রেটেড ফ্রিল্যান্সার হওয়ার সিক্রেট গাইডলাইন\"]},{\"title\":\"মডিউল ৮: লাইভ এজেন্সি ইন্টার্নশিপ ও লাইফলং ল্যাব সাপোর্ট (Internship & Lab Access)\",\"topics\":[\"মর্নিং-আইটি এজেন্সির রিয়েল ক্লায়েন্ট প্রজেক্টে ইন্টার্নশিপ সুবিধা\",\"চাঁপাইনবাবগঞ্জ সদর ল্যাবে ফ্রি হাই-স্পেক কম্পিউটার ও ওয়াইফাই এক্সেস\",\"সরাসরি মেন্টরদের সাথে বসে লাইভ প্রবলেম সলভিং ও অর্ডার সাপোর্ট\",\"কোর্স সমাপনী প্রাতিষ্ঠানিক সার্টিফিকেট প্রদান ও লাইফলং কমিউনিটি\"]}]', '52', '21000', '21000', '🔥 ফ্ল্যাগশিপ অল-ইন-ওয়ান মাস্টারকোর্স', '60', '1850', '1', '2026-09-01 13:10:59', '2026-09-18 22:27:45', 'default', NULL, 'approved', NULL, '1'),
('4', 'Full-Stack Laravel 11 & Vue.js Pro Mastery', 'full-stack-laravel-11-vuejs-pro-mastery', 'Web Development', '21', 'images/course-graphic-design-3d.jpg', 'Complete hands-on full-stack development mastercourse with Laravel 11, Vue 3, Inertia and API Architecture.', '[{\"title\":\"Module 1: Advanced Laravel Architecture & Design Patterns\",\"topics\":[\"Service Layer & Repository Pattern\",\"Form Requests & Custom Validation\",\"Custom Middleware & Auth Gates\"]},{\"title\":\"Module 2: Vue 3 Composition API & State Management\",\"topics\":[\"Reactivity Core & Composables\",\"Pinia Store Management\",\"Inertia.js Full-Stack Hydration\"]}]', '16', '15000', '10000', 'Career Track', '48', '0', '0', '2026-09-18 23:00:50', '2026-09-18 23:00:50', 'percent', '18', 'approved', NULL, '1'),
('5', 'Web development', 'web-development', 'Web Development', '22', 'images/banner.jpg', 'httdhthttdhththsnjnvkjdnvkjdfskvks', '[{\"title\":\"Module 1: ফাউন্ডেশন ও বেসিক কনসেপ্ট\",\"topics\":[\"কোর্স পরিচিতি ও সফটওয়্যার ইন্সটলেশন\",\"টুলস ও এনভায়রনমেন্ট সেটআপ\",\"প্রাথমিক প্রজেক্ট ওয়ার্কফ্লো\"]},{\"title\":\"Module 2: অ্যাডভান্সড স্কিলস ও রিয়েল-ওয়ার্ল্ড প্রজেক্ট\",\"topics\":[\"লাইভ প্রজেক্ট ডেভেলপমেন্ট\",\"সমস্যা সমাধান ও সেরা উপায়সমূহ\",\"ক্লায়েন্ট ডেলিভারি টেকনিক\"]}]', '12', '500', '450', 'Career Track', '36', '0', '0', '2026-09-18 23:06:40', '2026-09-18 23:08:25', 'percentage', NULL, 'approved', NULL, '1');

-- --------------------------------------------------------
-- Structure for table `enrollments`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `enrollments`;
CREATE TABLE `enrollments` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `course_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `name` varchar(255) NOT NULL,
  `email` varchar(255) NOT NULL,
  `phone` varchar(255) NOT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'bkash',
  `transaction_id` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL DEFAULT '0',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `notes` longtext DEFAULT NULL,
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `enrollments` (7 rows)

INSERT INTO `enrollments` (`id`, `course_id`, `user_id`, `name`, `email`, `phone`, `payment_method`, `transaction_id`, `amount`, `status`, `notes`, `created_at`, `updated_at`) VALUES
('1', '1', NULL, 'MD RAKIBUL ISLAM', 'rakibul2623@gmail.com', '01401463292', 'uddoktapay', 'INIT_6A96802E086CF', '21000', 'approved', 'Initiated online admission via UddoktaPay Gateway.', '2026-09-01 13:35:10', '2026-09-01 17:15:53'),
('2', '1', '7', 'Senior Test Student', 'gating_test_6aab9e4c36ba5@example.com', '+8801790820669', 'bkash', 'BKASH_TEST_6AAB9E4C7A21B', '21000', 'approved', 'Admission applied by student', '2026-09-17 14:01:16', '2026-09-17 14:01:16'),
('5', '1', '14', 'Shohel Rana Student', 'student_referred_6aad6393777e7@gmail.com', '+8801812306368', 'bkash', 'TRX_TEST_6AAD6393C4B10', '18000', 'approved', NULL, '2026-09-18 22:15:15', '2026-09-18 22:15:15'),
('6', '1', '15', 'Shohel Rana Student', 'student_referred_6aad63a2c5990@gmail.com', '+8801812892921', 'bkash', 'TRX_TEST_6AAD63A334E8B', '18000', 'approved', NULL, '2026-09-18 22:15:31', '2026-09-18 22:15:31'),
('7', '1', '4', 'Farhana Akther', 'farhana.chapai@gmail.com', '+880 1912-334455', 'uddoktapay', 'INIT_6AAD65C956199', '21000', 'approved', 'Initiated online admission via UddoktaPay Gateway.', '2026-09-18 22:24:41', '2026-09-18 23:00:43'),
('8', '1', '16', 'Self Referrer Test', 'self_referrer_6aad66801ac72@morningit.org', '+8801999695571', 'bkash', NULL, '21000', 'approved', NULL, '2026-09-18 22:27:44', '2026-09-18 22:27:44'),
('9', '1', '18', 'Legit Student', 'legit_student_6aad6680a83a0@morningit.org', '+8801888567390', 'bkash', NULL, '20000', 'approved', NULL, '2026-09-18 22:27:44', '2026-09-18 22:27:44');

-- --------------------------------------------------------
-- Structure for table `invoices`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `invoices`;
CREATE TABLE `invoices` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `invoice_no` varchar(255) NOT NULL,
  `enrollment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `course_id` bigint(20) UNSIGNED DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_email` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `customer_whatsapp` varchar(255) DEFAULT NULL,
  `amount` decimal(10,2) NOT NULL,
  `subtotal` decimal(10,2) NOT NULL DEFAULT '0',
  `discount` decimal(10,2) NOT NULL DEFAULT '0',
  `currency` varchar(255) NOT NULL DEFAULT 'BDT',
  `payment_method` varchar(255) NOT NULL DEFAULT 'online',
  `transaction_id` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'paid',
  `payment_date` timestamp DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `items` longtext DEFAULT NULL,
  `email_sent_at` timestamp DEFAULT NULL,
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `invoices_invoice_no_unique` (`invoice_no`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `invoices` (4 rows)

INSERT INTO `invoices` (`id`, `invoice_no`, `enrollment_id`, `user_id`, `course_id`, `customer_name`, `customer_email`, `customer_phone`, `customer_whatsapp`, `amount`, `subtotal`, `discount`, `currency`, `payment_method`, `transaction_id`, `status`, `payment_date`, `description`, `items`, `email_sent_at`, `created_at`, `updated_at`) VALUES
('1', 'INV-20260901-0001', '1', NULL, '1', 'MD RAKIBUL ISLAM', 'rakibul2623@gmail.com', '01401463292', '01401463292', '21000', '21000', '0', 'BDT', 'uddoktapay', 'INIT_6A96802E086CF', 'paid', '2026-09-01 17:15:53', 'Admission for All In One Freelancing Course (অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স)', '[{\"title\":\"All In One Freelancing Course (\\u0985\\u09b2 \\u0987\\u09a8 \\u0993\\u09af\\u09bc\\u09be\\u09a8 \\u09ab\\u09cd\\u09b0\\u09bf\\u09b2\\u09cd\\u09af\\u09be\\u09a8\\u09cd\\u09b8\\u09bf\\u0982 \\u0995\\u09cb\\u09b0\\u09cd\\u09b8)\",\"subtitle\":\"Live Classes, Computer Lab Access & Mentorship Project Training\",\"price\":21000,\"qty\":1}]', '2026-09-01 17:15:55', '2026-09-01 17:15:53', '2026-09-01 17:15:55'),
('3', 'INV-20260917-0002', '2', '7', '1', 'Senior Test Student', 'gating_test_6aab9e4c36ba5@example.com', '+8801790820669', '+8801790820669', '21000', '21000', '0', 'BDT', 'bkash', 'BKASH_TEST_6AAB9E4C7A21B', 'paid', '2026-09-17 14:01:16', 'Admission for All In One Freelancing Course (অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স)', '[{\"title\":\"All In One Freelancing Course (\\u0985\\u09b2 \\u0987\\u09a8 \\u0993\\u09af\\u09bc\\u09be\\u09a8 \\u09ab\\u09cd\\u09b0\\u09bf\\u09b2\\u09cd\\u09af\\u09be\\u09a8\\u09cd\\u09b8\\u09bf\\u0982 \\u0995\\u09cb\\u09b0\\u09cd\\u09b8)\",\"subtitle\":\"Live Classes, Computer Lab Access & Mentorship Project Training\",\"price\":21000,\"qty\":1}]', '2026-09-17 14:01:19', '2026-09-17 14:01:16', '2026-09-17 14:01:19'),
('4', 'INV-20260917-0003', NULL, NULL, '1', 'Senior Test Student', 'gating_test_6aab9e640af56@example.com', '+8801779627960', '+8801779627960', '21000', '21000', '0', 'BDT', 'bkash', 'BKASH_TEST_6AAB9E64517F7', 'paid', '2026-09-17 14:01:40', 'Admission for All In One Freelancing Course (অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স)', '[{\"title\":\"All In One Freelancing Course (\\u0985\\u09b2 \\u0987\\u09a8 \\u0993\\u09af\\u09bc\\u09be\\u09a8 \\u09ab\\u09cd\\u09b0\\u09bf\\u09b2\\u09cd\\u09af\\u09be\\u09a8\\u09cd\\u09b8\\u09bf\\u0982 \\u0995\\u09cb\\u09b0\\u09cd\\u09b8)\",\"subtitle\":\"Live Classes, Computer Lab Access & Mentorship Project Training\",\"price\":21000,\"qty\":1}]', '2026-09-17 14:01:41', '2026-09-17 14:01:40', '2026-09-17 14:01:41'),
('5', 'INV-20260918-0007', '7', '4', '1', 'Farhana Akther', 'farhana.chapai@gmail.com', '+880 1912-334455', '+880 1912-334455', '21000', '21000', '0', 'BDT', 'uddoktapay', 'INIT_6AAD65C956199', 'paid', '2026-09-18 23:00:43', 'Admission for All In One Freelancing Course (অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স)', '[{\"title\":\"All In One Freelancing Course (\\u0985\\u09b2 \\u0987\\u09a8 \\u0993\\u09af\\u09bc\\u09be\\u09a8 \\u09ab\\u09cd\\u09b0\\u09bf\\u09b2\\u09cd\\u09af\\u09be\\u09a8\\u09cd\\u09b8\\u09bf\\u0982 \\u0995\\u09cb\\u09b0\\u09cd\\u09b8)\",\"subtitle\":\"Live Classes, Computer Lab Access & Mentorship Project Training\",\"price\":21000,\"qty\":1}]', '2026-09-18 23:00:45', '2026-09-18 23:00:43', '2026-09-18 23:00:45');

-- --------------------------------------------------------
-- Structure for table `live_classes`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `live_classes`;
CREATE TABLE `live_classes` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `course_id` bigint(20) UNSIGNED DEFAULT NULL,
  `title` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'General',
  `topic_outline` longtext NOT NULL,
  `instructor_name` varchar(255) NOT NULL,
  `instructor_avatar` varchar(255) DEFAULT NULL,
  `meet_link` varchar(255) NOT NULL,
  `platform` varchar(255) NOT NULL DEFAULT 'Google Meet',
  `start_at` timestamp NOT NULL,
  `end_at` timestamp NOT NULL,
  `is_live` tinyint(1) NOT NULL DEFAULT '0',
  `recording_url` varchar(255) DEFAULT NULL,
  `resource_links` longtext DEFAULT NULL,
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Structure for table `seminars`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `seminars`;
CREATE TABLE `seminars` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'ফ্রিল্যান্সিং ক্যারিয়ার',
  `speaker_name` varchar(255) NOT NULL DEFAULT 'জাকির হোসাইন ও মেন্টর প্যানেল',
  `platform` varchar(255) NOT NULL DEFAULT 'Google Meet + ক্যাম্পাস ল্যাব',
  `meet_link` varchar(255) NOT NULL DEFAULT 'https://meet.google.com/mit-free-seminar',
  `start_at` timestamp NOT NULL,
  `end_at` timestamp DEFAULT NULL,
  `topic_outline` longtext DEFAULT NULL,
  `thumbnail` varchar(255) DEFAULT NULL,
  `recording_url` varchar(255) DEFAULT NULL,
  `is_live` tinyint(1) NOT NULL DEFAULT '0',
  `registered_count` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `seminars` (1 rows)

INSERT INTO `seminars` (`id`, `title`, `category`, `speaker_name`, `platform`, `meet_link`, `start_at`, `end_at`, `topic_outline`, `thumbnail`, `recording_url`, `is_live`, `registered_count`, `created_at`, `updated_at`) VALUES
('1', 'ফ্রি ফ্রিল্যান্সিং ও গ্রাফিক্স ক্যারিয়ার মাস্টারক্লাস', 'ফ্রিল্যান্সিং ক্যারিয়ার', 'জাকির হোসাইন', 'Google Meet + ক্যাম্পাস ল্যাব', 'https://meet.google.com/mit-free-seminar', '2026-09-02 19:13:40', '2026-09-02 21:13:40', 'আন্তর্জাতিক মার্কেটপ্লেস ও ক্যারিয়ার গাইডলাইন।', NULL, NULL, '0', '35', '2026-09-01 19:13:40', '2026-09-01 19:13:40');

-- --------------------------------------------------------
-- Structure for table `notices`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `notices`;
CREATE TABLE `notices` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'Academic',
  `content` longtext NOT NULL,
  `attachment_url` varchar(255) DEFAULT NULL,
  `is_pinned` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `notices_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Structure for table `micro_jobs`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `micro_jobs`;
CREATE TABLE `micro_jobs` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'facebook',
  `reward_amount` decimal(10,2) NOT NULL,
  `total_slots` int(11) NOT NULL,
  `completed_slots` int(11) NOT NULL DEFAULT '0',
  `instructions` longtext NOT NULL,
  `target_url` varchar(255) NOT NULL,
  `timer_seconds` int(11) NOT NULL DEFAULT '0',
  `badge` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'active',
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  `proof_required` varchar(255) DEFAULT NULL,
  `currency` varchar(255) NOT NULL DEFAULT 'USD',
  `estimated_minutes` int(11) NOT NULL DEFAULT '2',
  `warning_rules` longtext DEFAULT NULL,
  `step_instructions` longtext DEFAULT NULL,
  `proof_type` varchar(255) NOT NULL DEFAULT 'both',
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `micro_jobs` (3 rows)

INSERT INTO `micro_jobs` (`id`, `title`, `category`, `reward_amount`, `total_slots`, `completed_slots`, `instructions`, `target_url`, `timer_seconds`, `badge`, `status`, `created_at`, `updated_at`, `proof_required`, `currency`, `estimated_minutes`, `warning_rules`, `step_instructions`, `proof_type`) VALUES
('1', 'Morning-IT অফিসিয়াল ফেসবুক পেইজে লাইক ও ফলো করুন', 'facebook', '20', '200', '0', '১. টার্গেট লিংকে ক্লিক করে আমাদের ফেসবুক অফিসিয়াল পেইজে প্রবেশ করুন।\n২. পেইজে Like ও Follow দিন।\n৩. আপনার ফেসবুক প্রোফাইল নাম ও স্ক্রিনশট প্রুফ হিসেবে জমা দিন।', 'https://facebook.com/morningit', '0', '⚡ Instant Pay', 'active', '2026-09-01 13:10:59', '2026-09-02 19:42:43', 'ফেসবুক প্রোফাইল নাম ও লাইক দেওয়া স্ক্রিনশট', 'BDT', '2', NULL, NULL, 'both'),
('3', 'Morning-IT গুগল ম্যাপসে ৫-স্টার পজিটিভ রিভিউ দিন', 'review', '50', '100', '0', '১. লিংকে গিয়ে আমাদের চাঁপাইনবাবগঞ্জ সেন্টারের জন্য ৫-স্টার রেটিং ও ভালো রিভিউ লিখুন।\n২. আপনার গুগল একাউন্টের নাম ও রিভিউয়ের স্ক্রিনশট দিন।', 'https://maps.google.com', '0', '💰 High Reward', 'active', '2026-09-01 13:10:59', '2026-09-02 19:42:43', 'গুগল একাউন্ট নাম ও রিভিউ স্ক্রিনশট', 'BDT', '2', NULL, NULL, 'both'),
('4', 'Morning-IT ব্লগ আর্টিকেল রিডিং ও নলেজ ভেরিফিকেশন', 'blog_read', '15', '300', '0', '১. সম্পূর্ণ ব্লগ টিউটোরিয়াল মনোযোগ সহকারে পড়ুন।\n২. পেজে অন্তত ৪৫ সেকেন্ড অবস্থান করে ভেরিফিকেশন কোড নিন।\n৩. প্রুফ টেক্সটে কোড ও সংক্ষিপ্ত সারাংশ লিখুন।', 'https://morning-it.com/blog', '45', '⏱️ 45s Timer', 'active', '2026-09-01 13:10:59', '2026-09-02 19:42:43', 'পেইজে থাকা ভেরিফিকেশন কোড ও সারাংশ', 'BDT', '2', NULL, NULL, 'both');

-- --------------------------------------------------------
-- Structure for table `job_submissions`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `job_submissions`;
CREATE TABLE `job_submissions` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `job_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `proof_text` longtext DEFAULT NULL,
  `screenshot_path` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `admin_feedback` longtext DEFAULT NULL,
  `reviewed_by` int(11) DEFAULT NULL,
  `reviewed_at` timestamp DEFAULT NULL,
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  `proof_link` varchar(255) DEFAULT NULL,
  `submitted_ip` varchar(255) DEFAULT NULL,
  `proof_data` longtext DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `job_submissions_job_id_user_id_unique` (`job_id`, `user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `job_submissions` (1 rows)

INSERT INTO `job_submissions` (`id`, `job_id`, `user_id`, `proof_text`, `screenshot_path`, `status`, `admin_feedback`, `reviewed_by`, `reviewed_at`, `created_at`, `updated_at`, `proof_link`, `submitted_ip`, `proof_data`) VALUES
('1', '1', '3', 'Followed page successfully', NULL, 'pending', NULL, NULL, NULL, '2026-09-14 15:10:51', '2026-09-14 15:10:51', NULL, NULL, NULL);

-- --------------------------------------------------------
-- Structure for table `wallets`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `wallets`;
CREATE TABLE `wallets` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `balance` decimal(10,2) NOT NULL DEFAULT '0',
  `pending_balance` decimal(10,2) NOT NULL DEFAULT '0',
  `total_withdrawn` decimal(10,2) NOT NULL DEFAULT '0',
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `wallets_user_id_unique` (`user_id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `wallets` (12 rows)

INSERT INTO `wallets` (`id`, `user_id`, `balance`, `pending_balance`, `total_withdrawn`, `created_at`, `updated_at`) VALUES
('1', '3', '0', '0', '0', '2026-09-01 13:10:59', '2026-09-18 22:01:57'),
('2', '1', '0', '0', '0', '2026-09-01 19:11:12', '2026-09-01 21:04:25'),
('3', '2', '0', '0', '0', '2026-09-01 21:44:39', '2026-09-01 21:44:39'),
('4', '4', '0', '0', '0', '2026-09-01 21:44:39', '2026-09-01 21:44:39'),
('5', '5', '0', '0', '0', '2026-09-01 21:44:39', '2026-09-01 21:44:39'),
('6', '6', '0', '0', '0', '2026-09-17 14:01:02', '2026-09-17 14:01:02'),
('7', '7', '0', '0', '0', '2026-09-17 14:01:16', '2026-09-17 14:01:16'),
('10', '13', '4320', '0', '0', '2026-09-18 22:15:15', '2026-09-18 22:15:31'),
('11', '16', '0', '0', '0', '2026-09-18 22:27:44', '2026-09-18 22:27:44'),
('12', '17', '7000', '0', '0', '2026-09-18 22:27:44', '2026-09-18 22:27:45'),
('15', '21', '0', '0', '0', '2026-09-18 23:00:49', '2026-09-18 23:00:49'),
('16', '22', '0', '0', '0', '2026-09-18 23:04:24', '2026-09-18 23:04:24');

-- --------------------------------------------------------
-- Structure for table `wallet_transactions`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `wallet_transactions`;
CREATE TABLE `wallet_transactions` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `wallet_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `type` varchar(255) NOT NULL,
  `description` varchar(255) NOT NULL,
  `reference_id` varchar(255) DEFAULT NULL,
  `created_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `wallet_transactions` (4 rows)

INSERT INTO `wallet_transactions` (`id`, `wallet_id`, `amount`, `type`, `description`, `reference_id`, `created_at`) VALUES
('3', '10', '2160', 'credit', '🎉 অ্যাফিলিয়েট কমিশন (12% (Course Custom)): All In One Freelancing Course (অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স) (ভর্তি হয়েছেন: Shohel Rana Student)', 'AFF_COURSE_5', '2026-09-18 22:15:15'),
('4', '10', '2160', 'credit', '🎉 অ্যাফিলিয়েট কমিশন (12% (Course Custom)): All In One Freelancing Course (অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স) (ভর্তি হয়েছেন: Shohel Rana Student)', 'AFF_COURSE_6', '2026-09-18 22:15:31'),
('5', '12', '2000', 'credit', '🎉 অ্যাফিলিয়েট কমিশন (10% (Global Default)): All In One Freelancing Course (অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স) (ভর্তি হয়েছেন: Legit Student)', 'AFF_COURSE_9', '2026-09-18 22:27:44'),
('6', '12', '5000', 'credit', '💼 ক্লায়েন্ট প্রজেক্ট রেফারেল কমিশন: E-Commerce Portal (ক্লায়েন্ট: Acme Corp)', 'AFF_LEAD_1', '2026-09-18 22:27:45');

-- --------------------------------------------------------
-- Structure for table `payout_requests`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `payout_requests`;
CREATE TABLE `payout_requests` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `amount` decimal(10,2) NOT NULL,
  `payment_method` varchar(255) NOT NULL,
  `account_number` varchar(255) NOT NULL,
  `account_type` varchar(255) NOT NULL DEFAULT 'personal',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `trx_id` varchar(255) DEFAULT NULL,
  `admin_note` longtext DEFAULT NULL,
  `processed_at` timestamp DEFAULT NULL,
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Structure for table `expenses`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `expenses`;
CREATE TABLE `expenses` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'Miscellaneous',
  `amount` decimal(10,2) NOT NULL,
  `expense_date` date NOT NULL,
  `payment_method` varchar(255) NOT NULL DEFAULT 'cash',
  `voucher_no` varchar(255) DEFAULT NULL,
  `receipt_url` varchar(255) DEFAULT NULL,
  `notes` longtext DEFAULT NULL,
  `created_by` int(11) DEFAULT NULL,
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `expenses` (3 rows)

INSERT INTO `expenses` (`id`, `title`, `category`, `amount`, `expense_date`, `payment_method`, `voucher_no`, `receipt_url`, `notes`, `created_by`, `created_at`, `updated_at`) VALUES
('1', 'ল্যাব ও ক্লাসরুম স্পেস মাসিক ভাড়া', 'Office Rent', '12000', '2026-08-27 17:22:08', 'Bank Asia', 'EXP-2026-001', NULL, 'চাঁপাইনবাবগঞ্জ সদর আইটি ল্যাব ভাড়া', '1', '2026-09-01 17:22:08', '2026-09-01 17:22:08'),
('2', 'হাই-স্পিড ডেডিকেটেড ফাইবার অপটিক ইন্টারনেট ও ওয়াইফাই বিল', 'Internet & Utilities', '2500', '2026-08-29 17:22:08', 'bKash', 'EXP-2026-002', NULL, '১০০ এমবিপিএস ব্রডব্যান্ড লাইন', '1', '2026-09-01 17:22:08', '2026-09-01 17:22:08'),
('3', 'Adobe Creative Cloud ও ল্যাব সফটওয়্যার লাইসেন্স', 'Software & Tools', '3500', '2026-08-30 17:22:08', 'bKash', 'EXP-2026-003', NULL, 'Illustrator, Premiere Pro ও Audition লাইসেন্স', '1', '2026-09-01 17:22:08', '2026-09-01 17:22:08');

-- --------------------------------------------------------
-- Structure for table `testimonials`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `testimonials`;
CREATE TABLE `testimonials` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `student_name` varchar(255) NOT NULL,
  `student_designation` varchar(255) DEFAULT NULL,
  `course_name` varchar(255) NOT NULL,
  `student_photo` varchar(255) DEFAULT NULL,
  `review_text` longtext NOT NULL,
  `earnings_badge` varchar(255) DEFAULT NULL,
  `video_url` varchar(255) DEFAULT NULL,
  `rating` int(11) NOT NULL DEFAULT '5',
  `is_featured` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Structure for table `support_tickets`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `support_tickets`;
CREATE TABLE `support_tickets` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `ticket_number` varchar(255) NOT NULL,
  `subject` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'General Query',
  `priority` varchar(255) NOT NULL DEFAULT 'medium',
  `message` longtext NOT NULL,
  `attachment` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'open',
  `admin_reply` longtext DEFAULT NULL,
  `replied_at` timestamp DEFAULT NULL,
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `support_tickets_ticket_number_unique` (`ticket_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Structure for table `newsletter_subscribers`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `newsletter_subscribers`;
CREATE TABLE `newsletter_subscribers` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `email` varchar(255) NOT NULL,
  `name` varchar(255) DEFAULT NULL,
  `ip_address` varchar(255) DEFAULT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `newsletter_subscribers_email_unique` (`email`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `newsletter_subscribers` (1 rows)

INSERT INTO `newsletter_subscribers` (`id`, `email`, `name`, `ip_address`, `is_active`, `created_at`, `updated_at`) VALUES
('1', 'rakibul.freelancer@morningit.com', NULL, '127.0.0.1', '1', '2026-09-01 14:54:57', '2026-09-01 14:54:57');

-- --------------------------------------------------------
-- Structure for table `newsletter_campaigns`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `newsletter_campaigns`;
CREATE TABLE `newsletter_campaigns` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `subject` varchar(255) NOT NULL,
  `target_group` varchar(255) NOT NULL DEFAULT 'all_subscribers',
  `recipients_count` int(11) NOT NULL DEFAULT '0',
  `content` longtext NOT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'sent',
  `sent_by` int(11) DEFAULT NULL,
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Structure for table `blog_posts`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `blog_posts`;
CREATE TABLE `blog_posts` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` varchar(255) NOT NULL DEFAULT 'ফ্রিল্যান্সিং ক্যারিয়ার',
  `author` varchar(255) NOT NULL DEFAULT 'Morning-IT Faculty',
  `read_time` varchar(255) NOT NULL DEFAULT '৫ মিনিট পাঠ',
  `thumbnail` varchar(255) DEFAULT NULL,
  `excerpt` longtext DEFAULT NULL,
  `content` longtext DEFAULT NULL,
  `is_published` tinyint(1) NOT NULL DEFAULT '1',
  `views_count` int(11) NOT NULL DEFAULT '0',
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `blog_posts_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `blog_posts` (6 rows)

INSERT INTO `blog_posts` (`id`, `title`, `slug`, `category`, `author`, `read_time`, `thumbnail`, `excerpt`, `content`, `is_published`, `views_count`, `created_at`, `updated_at`) VALUES
('1', 'প্রফেশনাল লোগো ডিজাইন ও ব্র্যান্ড আইডেন্টিটি তৈরির পূর্ণাঙ্গ গাইডলাইন', 'mastering-professional-logo-design-branding-guide', 'লোগো ও ব্র্যান্ডিং', 'Morning-IT Design Faculty', '৬ মিনিট পাঠ', 'images/seminar-logo-design.jpg', 'অ্যাডোবি ইলাস্ট্রেটরে ভেক্টর গ্রাফিক্স, কালার সাইকোলজি এবং আন্তর্জাতিক বায়ারদের জন্য ব্র্যান্ড গাইডলাইন প্যাকেজ তৈরির বাস্তব কৌশল।', 'লোগো ডিজাইন শুধুমাত্র একটি গ্রাফিক আর্ট নয়, বরং একটি ব্র্যান্ডের প্রধান পরিচিতি। মর্নিং-আইটি অল-ইন-ওয়ান ফ্রিল্যান্সিং কোর্সের লোগো ডিজাইন মডিউলে যা যা গুরুত্ব দেওয়া হয়:\n\n### ১. ভেক্টর জ্যামিতি ও গ্রিড সিস্টেম\nঅ্যাডোবি ইলাস্ট্রেটরে গোল্ডেন রেশিও এবং পিক্সেল-পারফেক্ট ভেক্টর আর্ট তৈরি করা শিখুন। ভেক্টর ফাইল যেকোনো স্কেলে রেজোলিউশন না হারিয়ে প্রিন্ট ও ওয়েব উভয় মাধ্যমে নিখুঁতভাবে ব্যবহারযোগ্য।\n\n### ২. কালার থিওরি ও ব্র্যান্ড সাইকোলজি\nকর্পোরেট বিজনেসের জন্য ব্লু বা ডার্ক টোন, হেলথ ও ফুডের জন্য গ্রিন/অরেঞ্জ এবং প্রিমিয়াম ব্র্যান্ডের জন্য গোল্ড/ব্ল্যাক কালার প্যালেটের যথার্থ ব্যবহার।\n\n### ৩. ফুল ব্র্যান্ডিং কিট ডেলিভারি\nFiverr ও Upwork-এ শুধু একটি PNG লোগো না দিয়ে সোর্স ফাইল (AI, EPS, SVG, PDF), বিজনেস কার্ড, লেটারহেড ও সোশ্যাল মিডিয়া কিট সরবরাহ করে ২০০-৫০০ ডলারের প্রিমিয়াম অর্ডার নেওয়া সম্ভব।\n\n*\"IT\'S NOT OVER TILL IT\'S OVER.\"* নিয়মিত প্র্যাকটিস ও সঠিক নির্দেশনাই আপনাকে পৌঁছে দেবে একজন সফল ডিজাইনার হিসেবে।', '1', '142', '2026-09-01 10:00:00', '2026-09-01 10:00:00'),
('2', 'মেটা ও গুগল অ্যাডস দিয়ে ক্লায়েন্টের সেলস বৃদ্ধির হাই-কনভার্টিং ফানেল স্ট্র্যাটেজি', 'meta-google-ads-high-converting-funnel-strategy', 'ডিজিটাল মার্কেটিং', 'Morning-IT Marketing Mentor', '৭ মিনিট পাঠ', 'images/seminar-digital-marketing.jpg', 'ফেসবুক অ্যাডস ও গুগল সার্চ ক্যাম্পেইন সেটআপ, পিক্সেল ট্র্যাকিং ও কম খরচে সর্বোচ্চ আরওএএস (ROAS) পাওয়ার মেথড।', 'ডিজিটাল মার্কেটিংয়ে শুধু অ্যাড রান করলেই সেলস আসে না, প্রয়োজন সঠিক টার্গেটিং ও স্ট্র্যাটেজিক সেলস ফানেল।\n\n### ১. ৩-লেয়ার সেলস ফানেল (TOFU, MOFU, BOFU)\n- **Top of Funnel (TOFU):** ব্র্যান্ড অ্যাওয়ারনেস ও ভিডিও ভিউজ দিয়ে কোল্ড অডিয়েন্স তৈরি।\n- **Middle of Funnel (MOFU):** সোশ্যাল এনগেজমেন্ট ও ওয়েবসাইট ভিজিট ট্র্যাকিং।\n- **Bottom of Funnel (BOFU):** ডায়নামিক রি-টার্গেটিং অ্যাডসের মাধ্যমে সরাসরি সেলস কনভার্সন।\n\n### ২. মেটা পিক্সেল ও কনভার্সন এপিআই (CAPI)\niOS আপডেটের পর সঠিক ডাটা ট্র্যাকিংয়ের জন্য সার্ভার-সাইড ট্র্যাকিং ও CAPI সেটআপ অত্যন্ত জরুরি, যা কোর্সে হাতে-কলমে প্র্যাকটিস করানো হয়।\n\n### ৩. আন্তর্জাতিক ই-কমার্স ক্লায়েন্ট অ্যাকুইজিশন\nShopify ও WooCommerce স্টোর মালিকদের জন্য ফেসবুক ও গুগল শপিং অ্যাড ম্যানেজ করে নিয়মিত মান্থলি রিটেইনার ক্লায়েন্ট পাওয়া যায়।', '1', '98', '2026-08-28 12:00:00', '2026-08-28 12:00:00'),
('3', 'ইউটিউব ও সোশ্যাল মিডিয়ার জন্য কমার্শিয়াল ভিডিও এডিটিং শেখার রোডম্যাপ', 'commercial-video-editing-premiere-pro-reels-roadmap', 'ভিডিও এডিটিং', 'Morning-IT Motion Faculty', '৫ মিনিট পাঠ', 'images/feedback-4.jpg', 'অ্যাডোবি প্রিমিয়ার প্রো এবং আফটার ইফেক্টস দিয়ে হাই-রিটেনশন শর্টস, কমার্শিয়াল প্রমো ও মোশন গ্রাফিক্স তৈরির প্র্যাকটিক্যাল গাইড।', 'বর্তমান সময়ে ভিডিও কন্টেন্টের চাহিদা শীর্ষে। ইউটিউব ক্রিয়েটর এবং ই-কমার্স ব্র্যান্ডগুলোর নিয়মিত দক্ষ ভিডিও এডিটর প্রয়োজন।\n\n### ১. প্রিমিয়ার প্রো তে হাই-স্পিড ওয়ার্কফ্লো\nকাটিং, স্মুথ ট্রানজিশন, B-Roll সিলেকশন ও কালার গ্রেডিং LUTs ব্যবহারের মাধ্যমে ভিডিওকে সিনেমাটিক লুক দেওয়া।\n\n### ২. ভাইরাল শর্টস ও রিলস এডিটিং ফর্মুলা\n- প্রথম ৩ সেকেন্ডে আকর্ষণীয় হুক (Visual + Sound Effect)\n- সাবটাইটেল অ্যানিমেশন ও মোশন গ্রাফিক্স\n- সাউন্ড ডিজাইন ও অডিও লেভেলিং\n\n### ৩. পোর্টফোলিও বিল্ডিং\n৫টি সম্পূর্ণ ভিন্ন ক্যাটাগরির (পডকাস্ট, প্রোডাক্ট কমার্শিয়াল, রিয়েল এস্টেট, ইউটিউব ব্লগ ও ট্রাভেল) প্রজেক্ট বানিয়ে ইউটিউব ও ড্রাইভ লিঙ্ক ক্লায়েন্টদের পাঠানো।', '1', '175', '2026-08-25 14:00:00', '2026-08-25 14:00:00'),
('4', 'ফিগমা ও ফটোশপে আধুনিক UI/UX ইন্টারফেস ও ব্যানার ডিজাইন মাস্টারি', 'ui-ux-figma-photoshop-creative-design-mastery', 'গ্রাফিক ও UI ডিজাইন', 'Morning-IT UI/UX Specialist', '৬ মিনিট পাঠ', 'images/seminar-graphic-design.jpg', 'ইউজার ফ্রেন্ডলি ওয়েব ও মোবাইল অ্যাপ লেআউট প্রোটোটাইপিং এবং কনভার্টিং সোশ্যাল মিডিয়া ব্যানার তৈরির ইন্ডাস্ট্রি স্ট্যান্ডার্ড টেকনিক।', 'ইউজার ইন্টারফেস (UI) এবং ইউজার এক্সপেরিয়েন্স (UX) ডিজাইন হলো আধুনিক ফ্রিল্যান্সিং মার্কেটের অন্যতম সর্বোচ্চ আয়ের সেক্টর।\n\n### ১. ফিগমা অটো-লেআউট ও কম্পোনেন্টস\nফিগমায় অটো-লেআউট, ভ্যারিয়েন্টস ও ডিজাইন সিস্টেম ব্যবহার করে দ্রুত রেসপন্সিভ ওয়েব ও মোবাইল অ্যাপ স্ক্রিন ডিজাইন।\n\n### ২. সোশ্যাল মিডিয়া অ্যাড ক্রিয়েটিভ (Photoshop)\nই-কমার্স পণ্যের জন্য ফটো ম্যানিপুলেশন, ব্যাকগ্রাউন্ড রিমুভ, লাইটিং ও শ্যাডো ম্যাচিং করে নজরকাড়া বিজ্ঞাপন ব্যানার তৈরি।\n\n### ৩. বেহ্যান্স ও ড্রিবল কেস স্টাডি\nশুধুমাত্র স্ক্রিনশট নয়, পুরো প্রজেক্টের রিসার্চ, ওয়্যারফ্রেম ও প্রোটোটাইপ সাজিয়ে আন্তর্জাতিক ক্লায়েন্ট আকর্ষণ করার কৌশল।', '1', '84', '2026-08-20 15:00:00', '2026-08-20 15:00:00'),
('5', 'আপওয়ার্ক ও ফাইভারে উইনিং প্রপোজাল রাইটিং এবং ক্লায়েন্ট ইংলিশ কমিউনিকেশন', 'winning-client-proposals-english-communication-guide', 'ফ্রিল্যান্সিং ক্যারিয়ার', 'Morning-IT Career Desk', '৮ মিনিট পাঠ', 'images/hero-real-students.jpg', 'বিদেশি বায়ারদের সাথে আত্মবিশ্বাসী মেসেজিং, কভার লেটার পারসোনালাইজেশন এবং লাইভ জুম কলে সফলভাবে ডিল ক্লোজ করার সিক্রেট ফ্রেমওয়ার্ক।', 'দক্ষতা অর্জনের পর সবচেয়ে গুরুত্বপূর্ণ ধাপ হলো সঠিক বায়ার কমিউনিকেশন ও প্রপোজাল রাইটিং।\n\n### ১. কাস্টমাইজড প্রপোজাল রাইটিং ফর্মুলা\n- প্রথম ২ লাইনে ক্লায়েন্টের প্রধান সমস্যার সরাসরি সমাধান উল্লেখ করুন।\n- পূর্বে করা প্রাসঙ্গিক ৩টি লাইভ কাজের পোর্টফোলিও লিঙ্ক যুক্ত করুন।\n- একটি ওপেন-এন্ডেড প্রশ্ন দিয়ে প্রপোজাল শেষ করুন যেন বায়ার রিপ্লাই দিতে আগ্রহী হয়।\n\n### ২. লাইভ জুম ইন্টারভিউ টিপস\n- আত্মবিশ্বাসী উচ্চারণ ও প্রফেশনাল বডি ল্যাঙ্গুয়েজ।\n- বায়ারের বাজেট ও টাইমলাইন নিশ্চিত হয়ে সঠিক মাইলস্টোন তৈরি।\n\n### ৩. লং-টার্ম ক্লায়েন্ট রিলেশনশিপ\nভালো কোয়ালিটির কাজ সময়মতো ডেলিভারি ও দ্রুত সাপোর্ট দিলে একজন বায়ার থেকেই নিয়মিত মাসিক আয় নিশ্চিত করা যায়।', '1', '210', '2026-08-15 16:00:00', '2026-08-15 16:00:00'),
('6', 'কমার্শিয়াল ভয়েস ওভার ও অডিও প্রোডাকশন দিয়ে অনলাইন আয়ের সুযোগ', 'voice-over-audio-production-freelancing-starter-guide', 'ভয়েস ওভার', 'Morning-IT Audio Faculty', '৪ মিনিট পাঠ', 'images/auth-students.jpg', 'অডাসিটি ও অ্যাডোবি অডিশনে ক্রিস্টাল ক্লিয়ার ভয়েস রেকর্ডিং, নয়েজ ক্যান্সেলেশন এবং বিজ্ঞাপন বা ইউটিউব ভিডিওর জন্য ডাবিং তৈরির নিয়ম।', 'ইউটিউব ভিডিও, টিভি বিজ্ঞাপন, ই-লার্নিং কোর্স ও অডিও বুকের জন্য ভয়েস ওভারের চাহিদা প্রতিনিয়ত বাড়ছে।\n\n### ১. হোম স্টুডিও সেটআপ ও মাইক্রোফোন\nবাজেট-ফ্রেন্ডলি কনডেনসার মাইক্রোফোন, পপ ফিল্টার ও অ্যাকোস্টিক ট্রিটমেন্ট দিয়ে ঘরে বসেই প্রফেশনাল রেকর্ডিং।\n\n### ২. অডিও এডিটিং ও নয়েজ রিডাকশন\nAudacity ও Adobe Audition সফটওয়্যারে ব্যাকগ্রাউন্ড নয়েজ রিমুভ, ইকুলাইজার (EQ), কম্প্রেসর ও নরম্যালাইজেশন প্রসেসিং।\n\n### ৩. স্ক্রিপ্ট ডেলিভারি ও টোন অফ ভয়েস\nবিজ্ঞাপনের জন্য এনার্জেটিক টোন, ডকুমেন্টারির জন্য সিরিয়াস টোন এবং টিউটোরিয়ালের জন্য ক্যাজুয়াল টোনে ভয়েস দেওয়ার দক্ষতা।', '1', '63', '2026-08-10 11:00:00', '2026-08-10 11:00:00');

-- --------------------------------------------------------
-- Structure for table `affiliate_leads`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `affiliate_leads`;
CREATE TABLE `affiliate_leads` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `user_id` bigint(20) UNSIGNED NOT NULL,
  `client_name` varchar(255) NOT NULL,
  `client_phone` varchar(255) NOT NULL,
  `client_email` varchar(255) DEFAULT NULL,
  `service_type` varchar(255) NOT NULL DEFAULT 'গ্রাফিক ও ব্র্যান্ড ডিজাইন',
  `project_title` varchar(255) NOT NULL,
  `project_description` longtext DEFAULT NULL,
  `estimated_budget` decimal(10,2) NOT NULL DEFAULT '0',
  `deal_amount` decimal(10,2) DEFAULT NULL,
  `commission_rate` decimal(10,2) NOT NULL DEFAULT '10',
  `commission_amount` decimal(10,2) NOT NULL DEFAULT '0',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `admin_notes` longtext DEFAULT NULL,
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `affiliate_leads` (2 rows)

INSERT INTO `affiliate_leads` (`id`, `user_id`, `client_name`, `client_phone`, `client_email`, `service_type`, `project_title`, `project_description`, `estimated_budget`, `deal_amount`, `commission_rate`, `commission_amount`, `status`, `admin_notes`, `created_at`, `updated_at`) VALUES
('1', '17', 'Acme Corp', '01712345678', NULL, 'Web Development', 'E-Commerce Portal', 'Custom Laravel Webshop', '50000', '50000', '10', '5000', 'completed_paid', 'Deal approved', '2026-09-18 22:27:45', '2026-09-18 22:27:45'),
('2', '3', 'zxz', '01785236978', NULL, 'লোগো ও ব্র্যান্ড আইডেন্টিটি ডিজাইন', 'zxczx', 'xczxczxzcxzc', '1500', NULL, '10', '0', 'pending', NULL, '2026-09-18 23:09:50', '2026-09-18 23:09:50');

-- --------------------------------------------------------
-- Structure for table `affiliate_commissions`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `affiliate_commissions`;
CREATE TABLE `affiliate_commissions` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `affiliate_id` bigint(20) UNSIGNED NOT NULL,
  `source_type` varchar(255) NOT NULL DEFAULT 'client_project',
  `source_id` bigint(20) UNSIGNED DEFAULT NULL,
  `referred_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sale_amount` decimal(10,2) NOT NULL DEFAULT '0',
  `commission_rate` decimal(10,2) NOT NULL DEFAULT '10',
  `commission_amount` decimal(10,2) NOT NULL DEFAULT '0',
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `payout_status` varchar(255) NOT NULL DEFAULT 'pending',
  `notes` longtext DEFAULT NULL,
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `affiliate_commissions` (4 rows)

INSERT INTO `affiliate_commissions` (`id`, `affiliate_id`, `source_type`, `source_id`, `referred_user_id`, `sale_amount`, `commission_rate`, `commission_amount`, `status`, `payout_status`, `notes`, `created_at`, `updated_at`) VALUES
('1', '13', 'course_admission', '5', '14', '18000', '12', '2160', 'approved', 'credited_to_wallet', 'কোর্স রেফারেল কমিশন (12% (Course Custom)): All In One Freelancing Course (অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স) (শিক্ষার্থী: Shohel Rana Student)', '2026-09-18 22:15:15', '2026-09-18 22:15:15'),
('2', '13', 'course_admission', '6', '15', '18000', '12', '2160', 'approved', 'credited_to_wallet', 'কোর্স রেফারেল কমিশন (12% (Course Custom)): All In One Freelancing Course (অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স) (শিক্ষার্থী: Shohel Rana Student)', '2026-09-18 22:15:31', '2026-09-18 22:15:31'),
('3', '17', 'course_admission', '9', '18', '20000', '10', '2000', 'approved', 'credited_to_wallet', 'কোর্স রেফারেল কমিশন (10% (Global Default)): All In One Freelancing Course (অল ইন ওয়ান ফ্রিল্যান্সিং কোর্স) (শিক্ষার্থী: Legit Student)', '2026-09-18 22:27:44', '2026-09-18 22:27:44'),
('4', '17', 'client_project', '1', NULL, '50000', '10', '5000', 'approved', 'credited_to_wallet', 'ক্লায়েন্ট প্রজেক্ট কমিশন: E-Commerce Portal (ক্লায়েন্ট: Acme Corp)', '2026-09-18 22:27:45', '2026-09-18 22:27:45');

-- --------------------------------------------------------
-- Structure for table `affiliate_link_clicks`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `affiliate_link_clicks`;
CREATE TABLE `affiliate_link_clicks` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `affiliate_id` bigint(20) UNSIGNED NOT NULL,
  `affiliate_code` varchar(255) NOT NULL,
  `target_url` varchar(255) NOT NULL DEFAULT '/',
  `ip_address` varchar(255) DEFAULT NULL,
  `device_type` varchar(255) NOT NULL DEFAULT 'Desktop',
  `user_agent` longtext DEFAULT NULL,
  `clicked_at` timestamp NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `expires_at` timestamp DEFAULT NULL,
  `is_converted` tinyint(1) NOT NULL DEFAULT '0',
  `converted_at` timestamp DEFAULT NULL,
  `converted_user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `converted_enrollment_id` bigint(20) UNSIGNED DEFAULT NULL,
  `commission_amount` decimal(10,2) NOT NULL DEFAULT '0',
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `affiliate_link_clicks_affiliate_code_index` (`affiliate_code`),
  KEY `affiliate_link_clicks_expires_at_index` (`expires_at`),
  KEY `affiliate_link_clicks_affiliate_id_is_converted_index` (`affiliate_id`, `is_converted`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `affiliate_link_clicks` (5 rows)

INSERT INTO `affiliate_link_clicks` (`id`, `affiliate_id`, `affiliate_code`, `target_url`, `ip_address`, `device_type`, `user_agent`, `clicked_at`, `expires_at`, `is_converted`, `converted_at`, `converted_user_id`, `converted_enrollment_id`, `commission_amount`, `created_at`, `updated_at`) VALUES
('1', '13', 'MIT0013SV5', 'http://localhost/courses/all-in-one-freelancing-course?ref=MIT0013SV5', '103.145.23.45', 'Mobile', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148', '2026-09-18 22:15:15', '2026-10-18 22:15:15', '1', '2026-09-18 22:15:15', '14', '5', '2160', '2026-09-18 22:15:15', '2026-09-18 22:15:15'),
('2', '13', 'MIT0013SV5', 'http://localhost/courses/all-in-one-freelancing-course?ref=MIT0013SV5', '103.145.23.45', 'Mobile', 'Mozilla/5.0 (iPhone; CPU iPhone OS 16_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148', '2026-09-18 22:15:30', '2026-10-18 22:15:30', '1', '2026-09-18 22:15:31', '15', '6', '2160', '2026-09-18 22:15:30', '2026-09-18 22:15:31'),
('3', '4', 'MIT0004HZQ', 'http://127.0.0.1:8000/courses/all-in-one-freelancing-course?ref=MIT0004HZQ', '127.0.0.1', 'Desktop', 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/153.0.0.0 Safari/537.36', '2026-09-18 22:24:35', '2026-10-18 22:24:35', '0', NULL, NULL, NULL, '0', '2026-09-18 22:24:35', '2026-09-18 22:24:35'),
('4', '16', 'MIT0016QVK', 'http://localhost/courses/all-in-one-freelancing-course?ref=mit0016qvk', '127.0.0.1', 'Desktop', 'Symfony', '2026-09-18 22:27:44', '2026-10-18 22:27:44', '1', '2026-09-18 22:27:44', '18', '9', '2000', '2026-09-18 22:27:44', '2026-09-18 22:27:44'),
('5', '17', 'MIT0017JHY', '/courses/test', '127.0.0.1', 'Desktop', NULL, '2026-08-18 22:27:44', '2026-09-17 22:27:44', '0', NULL, NULL, NULL, '0', '2026-09-18 22:27:44', '2026-09-18 22:27:44');

-- --------------------------------------------------------
-- Structure for table `service_orders`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `service_orders`;
CREATE TABLE `service_orders` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `order_number` varchar(255) NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `service_title` varchar(255) NOT NULL,
  `service_slug` varchar(255) DEFAULT NULL,
  `customer_name` varchar(255) NOT NULL,
  `customer_phone` varchar(255) NOT NULL,
  `customer_email` varchar(255) DEFAULT NULL,
  `business_name` varchar(255) DEFAULT NULL,
  `requirements` longtext NOT NULL,
  `budget_range` varchar(255) DEFAULT NULL,
  `agreed_price` decimal(10,2) NOT NULL DEFAULT '0',
  `paid_amount` decimal(10,2) NOT NULL DEFAULT '0',
  `deadline` date DEFAULT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `status` varchar(255) NOT NULL DEFAULT 'pending',
  `priority` varchar(255) NOT NULL DEFAULT 'normal',
  `admin_notes` longtext DEFAULT NULL,
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_orders_status_index` (`status`),
  KEY `service_orders_customer_phone_index` (`customer_phone`),
  UNIQUE KEY `service_orders_order_number_unique` (`order_number`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `service_orders` (6 rows)

INSERT INTO `service_orders` (`id`, `order_number`, `user_id`, `service_title`, `service_slug`, `customer_name`, `customer_phone`, `customer_email`, `business_name`, `requirements`, `budget_range`, `agreed_price`, `paid_amount`, `deadline`, `attachment_path`, `status`, `priority`, `admin_notes`, `created_at`, `updated_at`) VALUES
('3', 'SRV-2609-0001', '29', 'লোগো ও ব্র্যান্ড আইডেন্টিটি (Logo Design & Brand Identity)', 'logo-oo-bryand-aidentiti-logo-design-brand-identity', 'তানভীর আহমেদ (Tanvir Ahmed)', '01711223344', 'tanvir.client@example.com', 'Tanvir Tech Innovations', 'আমাদের টেক স্টার্টআপের জন্য একটি মডার্ন মিনিমালিস্টিক লোগো ও ব্র্যান্ড গাইড প্রয়োজন। কালার স্কিম: গোল্ডেন ও নেভি ব্লু।', '৪,০০০ টাকা', '4500', '0', '2026-09-22 00:00:00', NULL, 'in_progress', 'normal', 'ক্লায়েন্টের সাথে ফোনে কথা হয়েছে, ৩ দিনের মধ্যে প্রথম ৩টি কনসেপ্ট জমা দেওয়া হবে।', '2026-09-19 00:32:17', '2026-09-19 00:32:17'),
('4', 'SRV-2609-0004', '1', '১. লোগো ও ব্র্যান্ড আইডেন্টিটি ডিজাইন', '1-logo-oo-bryand-aidentiti-dijain', 'Zakir Hossain', '01707240307', 'admin@morning-it.com', 'zxcxzc', 'ccxzdsasadads', '5000', '0', '0', NULL, NULL, 'pending', 'normal', NULL, '2026-09-19 00:40:15', '2026-09-19 00:40:15'),
('5', 'SRV-2609-0005', '22', '২. গ্রাফিক ডিজাইন ও UI/UX ইন্টারফেস', '2-grafik-dijain-oo-uiux-intarfes', 'ToonTez', '01612035421', 'toontez2@gmail.com', NULL, 'vdxfvxddxv', '5000', '0', '0', NULL, NULL, 'pending', 'normal', NULL, '2026-09-19 00:41:10', '2026-09-19 00:41:10'),
('6', 'SRV-2609-0006', '22', '২. গ্রাফিক ডিজাইন ও UI/UX ইন্টারফেস', '2-grafik-dijain-oo-uiux-intarfes', 'ToonTez', '01612035421', 'toontez2@gmail.com', NULL, 'vdxfvxddxv', '5000', '0', '0', NULL, NULL, 'pending', 'normal', NULL, '2026-09-19 00:41:51', '2026-09-19 00:41:51'),
('7', 'SRV-2609-0007', '22', '৩. ওয়েবসাইট ও কাস্টম সফটওয়্যার ডেভেলপমেন্ট', '3-websait-oo-kastm-sftwzar-develpment', 'ToonTez', '01612035421', 'toontez2@gmail.com', NULL, 'gfbgbcbgcxbcgf', '5000', '0', '0', NULL, NULL, 'pending', 'normal', NULL, '2026-09-19 00:43:26', '2026-09-19 00:43:26'),
('10', 'SRV-2609-0008', '22', '২. গ্রাফিক ডিজাইন ও UI/UX ইন্টারফেস', '2-grafik-dijain-oo-uiux-intarfes', 'ToonTez', '01612035421', 'toontez2@gmail.com', 'bd', 'xaaaxcdvdxvdcxcdzc', '50000', '0', '0', NULL, NULL, 'pending', 'normal', NULL, '2026-09-19 00:48:56', '2026-09-19 00:48:56');

-- --------------------------------------------------------
-- Structure for table `service_order_messages`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `service_order_messages`;
CREATE TABLE `service_order_messages` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `service_order_id` bigint(20) UNSIGNED NOT NULL,
  `user_id` bigint(20) UNSIGNED DEFAULT NULL,
  `sender_type` varchar(255) NOT NULL DEFAULT 'client',
  `message` longtext NOT NULL,
  `attachment_path` varchar(255) DEFAULT NULL,
  `is_read` tinyint(1) NOT NULL DEFAULT '0',
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `service_order_messages_is_read_index` (`is_read`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `service_order_messages` (10 rows)

INSERT INTO `service_order_messages` (`id`, `service_order_id`, `user_id`, `sender_type`, `message`, `attachment_path`, `is_read`, `created_at`, `updated_at`) VALUES
('5', '3', '29', 'client', '📋 প্রজেক্ট বিবরণ ও প্রাথমিক চাহিদা:\n\nআমাদের টেক স্টার্টআপের জন্য একটি মডার্ন মিনিমালিস্টিক লোগো ও ব্র্যান্ড গাইড প্রয়োজন। কালার স্কিম: গোল্ডেন ও নেভি ব্লু।\n\n💰 আনুমানিক বাজেট: ৪,০০০ টাকা', NULL, '1', '2026-09-19 00:32:17', '2026-09-19 00:51:20'),
('6', '3', '29', 'client', 'হ্যালো অ্যাডমিন ভাই, আমাদের লোগোর সাথে একটি বিজনেস কার্ডের মকআপও কী পেতে পারি?', NULL, '1', '2026-09-19 00:32:17', '2026-09-19 00:51:20'),
('7', '3', '1', 'admin', 'হ্যাঁ তানভীর ভাই, অবশ্যই! আমরা বিজনেস কার্ড ও লেটারহেড মকআপও প্যাকেজের সাথে অন্তর্ভুক্ত করে দিচ্ছি।', NULL, '0', '2026-09-19 00:32:17', '2026-09-19 00:32:17'),
('8', '3', '1', 'admin', '🔔 [স্ট্যাটাস আপডেট]: আপনার অর্ডারের বর্তমান অবস্থা পরিবর্তিত হয়ে \"কাজ চলমান (In Progress)\"-এ আপডেট করা হয়েছে।', NULL, '0', '2026-09-19 00:32:17', '2026-09-19 00:32:17'),
('9', '4', '1', 'client', '📋 প্রজেক্ট বিবরণ ও প্রাথমিক চাহিদা:\n\nccxzdsasadads\n\n💰 আনুমানিক বাজেট: 5000', NULL, '0', '2026-09-19 00:40:15', '2026-09-19 00:40:15'),
('10', '5', '22', 'client', '📋 প্রজেক্ট বিবরণ ও প্রাথমিক চাহিদা:\n\nvdxfvxddxv\n\n💰 আনুমানিক বাজেট: 5000', NULL, '0', '2026-09-19 00:41:10', '2026-09-19 00:41:10'),
('11', '6', '22', 'client', '📋 প্রজেক্ট বিবরণ ও প্রাথমিক চাহিদা:\n\nvdxfvxddxv\n\n💰 আনুমানিক বাজেট: 5000', NULL, '0', '2026-09-19 00:41:51', '2026-09-19 00:41:51'),
('12', '7', '22', 'client', '📋 প্রজেক্ট বিবরণ ও প্রাথমিক চাহিদা:\n\ngfbgbcbgcxbcgf\n\n💰 আনুমানিক বাজেট: 5000', NULL, '0', '2026-09-19 00:43:26', '2026-09-19 00:43:26'),
('16', '10', '22', 'client', '📋 প্রজেক্ট বিবরণ ও প্রাথমিক চাহিদা:\n\nxaaaxcdvdxvdcxcdzc\n\n💰 আনুমানিক বাজেট: 50000', NULL, '1', '2026-09-19 00:48:56', '2026-09-19 00:51:07'),
('17', '10', '22', 'client', 'hi', NULL, '1', '2026-09-19 00:49:32', '2026-09-19 00:51:07');

-- --------------------------------------------------------
-- Structure for table `agency_services`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `agency_services`;
CREATE TABLE `agency_services` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `english_title` varchar(255) DEFAULT NULL,
  `slug` varchar(255) NOT NULL,
  `badge_text` varchar(255) DEFAULT NULL DEFAULT 'স্পেশালাইজড সার্ভিস',
  `badge_color` varchar(255) NOT NULL DEFAULT 'pink',
  `icon_key` varchar(255) NOT NULL DEFAULT 'design',
  `tagline` longtext DEFAULT NULL,
  `description` longtext DEFAULT NULL,
  `features` longtext DEFAULT NULL,
  `starting_price` varchar(255) DEFAULT NULL,
  `sort_order` int(11) NOT NULL DEFAULT '0',
  `is_featured` tinyint(1) NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `agency_services_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `agency_services` (7 rows)

INSERT INTO `agency_services` (`id`, `title`, `english_title`, `slug`, `badge_text`, `badge_color`, `icon_key`, `tagline`, `description`, `features`, `starting_price`, `sort_order`, `is_featured`, `is_active`, `created_at`, `updated_at`) VALUES
('1', '১. লোগো ও ব্র্যান্ড আইডেন্টিটি ডিজাইন', 'Logo Design & Brand Identity', 'logo-design-brand-identity', 'ব্র্যান্ডিং সলিউশন', 'blue', 'logo', 'ব্যবসায়ের লক্ষ্য ও দর্শনের সাথে মানানসই সম্পূর্ণ মৌলিক ও প্রিমিয়াম ভেক্টর লোগো, ব্র্যান্ড কালার প্যালেট, টাইপোগ্রাফি এবং কমপ্লিট ব্র্যান্ড স্টাইল গাইড তৈরি।', NULL, '[\"\\u09e7\\u09e6\\u09e6% \\u0987\\u0989\\u09a8\\u09bf\\u0995 \\u0993 \\u0995\\u09aa\\u09bf\\u09b0\\u09be\\u0987\\u099f \\u09b8\\u09c1\\u09b0\\u0995\\u09cd\\u09b7\\u09bf\\u09a4 \\u09ad\\u09c7\\u0995\\u09cd\\u099f\\u09b0 \\u09b2\\u09cb\\u0997\\u09cb\",\"\\u0995\\u09ae\\u09aa\\u09cd\\u09b2\\u09bf\\u099f \\u09ac\\u09cd\\u09b0\\u09cd\\u09af\\u09be\\u09a8\\u09cd\\u09a1 \\u09ac\\u09c1\\u0995 \\u0993 \\u09b8\\u09cd\\u099f\\u09be\\u0987\\u09b2 \\u0997\\u09be\\u0987\\u09a1\\u09b2\\u09be\\u0987\\u09a8\",\"\\u09aa\\u09cd\\u09b0\\u09bf\\u09a8\\u09cd\\u099f \\u0993 \\u09a1\\u09bf\\u099c\\u09bf\\u099f\\u09be\\u09b2\\u09c7\\u09b0 \\u09b8\\u09ac \\u09b8\\u09cb\\u09b0\\u09cd\\u09b8 \\u09ab\\u09be\\u0987\\u09b2 (AI, EPS, SVG, PNG)\"]', '৳ ৩,০০০+', '1', '0', '1', '2026-09-19 00:37:46', '2026-09-19 00:52:55'),
('2', '২. গ্রাফিক ডিজাইন ও UI/UX ইন্টারফেস', 'Graphic Design & UI/UX Interface', 'graphic-design-ui-ux', 'গ্রাফিক ও UI/UX', 'purple', 'design', 'সোশ্যাল মিডিয়া অ্যাড ব্যানার, প্রোডাক্ট প্যাকেজিং, ব্রোশার এবং ফিগমা (Figma) দিয়ে আধুনিক হাই-কনভার্টিং ওয়েবসাইট ও মোবাইল অ্যাপ ইউজার ইন্টারফেস ডিজাইন।', NULL, '[\"\\u09b8\\u09cb\\u09b6\\u09cd\\u09af\\u09be\\u09b2 \\u09ae\\u09bf\\u09a1\\u09bf\\u09df\\u09be \\u0995\\u09cd\\u09af\\u09be\\u09ae\\u09cd\\u09aa\\u09c7\\u0987\\u09a8 \\u09ac\\u09cd\\u09af\\u09be\\u09a8\\u09be\\u09b0 \\u0993 \\u09ab\\u09cd\\u09b2\\u09be\\u09af\\u09bc\\u09be\\u09b0\",\"Figma \\u09b2\\u09cd\\u09af\\u09be\\u09a8\\u09cd\\u09a1\\u09bf\\u0982 \\u09aa\\u09c7\\u099c \\u0993 \\u0985\\u09cd\\u09af\\u09be\\u09aa \\u09aa\\u09cd\\u09b0\\u09cb\\u099f\\u09cb\\u099f\\u09be\\u0987\\u09aa \\u09a1\\u09bf\\u099c\\u09be\\u0987\\u09a8\",\"\\u0995\\u09ae\\u09be\\u09b0\\u09cd\\u09b6\\u09bf\\u09df\\u09be\\u09b2 \\u09aa\\u09cd\\u09af\\u09be\\u0995\\u09c7\\u099c\\u09bf\\u0982 \\u0993 \\u09e9D \\u09ae\\u0995\\u0986\\u09aa \\u09aa\\u09cd\\u09b0\\u09c7\\u099c\\u09c7\\u09a8\\u09cd\\u099f\\u09c7\\u09b6\\u09a8\"]', '৳ ২,৫০০+', '2', '0', '1', '2026-09-19 00:37:46', '2026-09-19 00:37:46'),
('3', '৩. ওয়েবসাইট ও কাস্টম সফটওয়্যার ডেভেলপমেন্ট', 'Web & Custom Software Development', 'web-software-development', 'MOST POPULAR', 'blue', 'web', 'ব্যবসার জন্য ফাস্ট-লোডিং, মোবাইল ফ্রেন্ডলি ও এসইও অপ্টিমাইজড আধুনিক বিজনেস ওয়েবসাইট, ইকমার্স প্ল্যাটফর্ম ও পূর্ণাঙ্গ ওয়েব অ্যাপ্লিকেশন ডেভেলপমেন্ট।', NULL, '[\"\\u09e7\\u09e6\\u09e6% \\u09b0\\u09c7\\u09b8\\u09cd\\u09aa\\u09a8\\u09cd\\u09b8\\u09bf\\u09ad \\u0993 \\u0986\\u09b2\\u09cd\\u099f\\u09cd\\u09b0\\u09be\\u09ab\\u09be\\u09b8\\u09cd\\u099f \\u0993\\u09df\\u09c7\\u09ac\\u09b8\\u09be\\u0987\\u099f\",\"\\u0985\\u09cd\\u09af\\u09be\\u09a1\\u09ae\\u09bf\\u09a8 \\u09a1\\u09cd\\u09af\\u09be\\u09b6\\u09ac\\u09cb\\u09b0\\u09cd\\u09a1 \\u0993 \\u0995\\u09a8\\u09cd\\u099f\\u09c7\\u09a8\\u09cd\\u099f \\u09ae\\u09cd\\u09af\\u09be\\u09a8\\u09c7\\u099c\\u09ae\\u09c7\\u09a8\\u09cd\\u099f\",\"\\u09aa\\u09c7\\u09ae\\u09c7\\u09a8\\u09cd\\u099f \\u0997\\u09c7\\u099f\\u0993\\u09df\\u09c7 \\u0993 \\u0995\\u09be\\u09b8\\u09cd\\u099f\\u09ae API \\u0987\\u09a8\\u09cd\\u099f\\u09bf\\u0997\\u09cd\\u09b0\\u09c7\\u09b6\\u09a8\"]', '৳ ১৫,০০০+', '3', '1', '1', '2026-09-19 00:37:46', '2026-09-19 00:37:46'),
('4', '৪. ডিজিটাল মার্কেটিং ও মেটা/গুগল অ্যাডস', 'Digital Marketing & Performance Ads', 'digital-marketing-performance-ads', 'হাই কনভার্সন', 'pink', 'marketing', 'টার্গেটেড ফেসবুক ও ইনস্টাগ্রাম (Meta) অ্যাডস ক্যাম্পেইন, গুগল সার্চ ও ইউটিউব ভিডিও মার্কেটিং, রিটার্গেটিং সেলস ফানেল এবং লিড জেনারেশন সলিউশন।', NULL, '[\"Meta Pixel \\u0993 Conversion API \\u099f\\u09cd\\u09b0\\u09cd\\u09af\\u09be\\u0995\\u09bf\\u0982 \\u09b8\\u09c7\\u099f\\u0986\\u09aa\",\"\\u09b9\\u09be\\u0987 ROAS \\u09b8\\u09c7\\u09b2\\u09b8 \\u0995\\u09cd\\u09af\\u09be\\u09ae\\u09cd\\u09aa\\u09c7\\u0987\\u09a8 \\u0993 \\u09b2\\u09bf\\u09a1 \\u09ab\\u09be\\u09a8\\u09c7\\u09b2\",\"Google Ads, YouTube Ads \\u0993 \\u09b2\\u09cb\\u0995\\u09be\\u09b2 \\u098f\\u09b8\\u0987\\u0993 \\u09ac\\u09c3\\u09a6\\u09cd\\u09a7\\u09bf\"]', '৳ ৫,০০০+', '4', '0', '1', '2026-09-19 00:37:46', '2026-09-19 00:37:46'),
('5', '৫. কমার্শিয়াল ভিডিও এডিটিং ও মোশন', 'Commercial Video Editing & Motion Graphics', 'video-editing-motion-graphics', 'ভিডিও ও মোশন', 'rose', 'video', 'ইউটিউব কনটেন্ট, ফেসবুক ও ইনস্টাগ্রাম রিলস, শর্টস, বিজ্ঞাপনী প্রমো ভিডিও, সিনেমাটিক কালার গ্রেডিং এবং ২D মোশন গ্রাফিক্স টাইটেল অ্যানিমেশন।', NULL, '[\"\\u09b8\\u09cb\\u09b6\\u09cd\\u09af\\u09be\\u09b2 \\u09ae\\u09bf\\u09a1\\u09bf\\u09df\\u09be \\u09b0\\u09bf\\u09b2\\u09b8, \\u09b6\\u09b0\\u09cd\\u099f\\u09b8 \\u0993 \\u09ac\\u09bf\\u099c\\u09cd\\u099e\\u09be\\u09aa\\u09a8\\u09c0 \\u0995\\u09be\\u099f\",\"\\u09b8\\u09bf\\u09a8\\u09c7\\u09ae\\u09be\\u099f\\u09bf\\u0995 \\u0995\\u09be\\u09b2\\u09be\\u09b0 \\u0997\\u09cd\\u09b0\\u09c7\\u09a1\\u09bf\\u0982 \\u0993 \\u09ae\\u09cb\\u09b6\\u09a8 \\u0997\\u09cd\\u09b0\\u09be\\u09ab\\u09bf\\u0995\\u09cd\\u09b8\",\"\\u09b9\\u09be\\u0987-\\u0995\\u09cb\\u09af\\u09bc\\u09be\\u09b2\\u09bf\\u099f\\u09bf \\u09b8\\u09be\\u0989\\u09a8\\u09cd\\u09a1 \\u09ae\\u09bf\\u0995\\u09cd\\u09b8\\u09bf\\u0982 \\u0993 \\u09a1\\u09be\\u09df\\u09be\\u09b2\\u0997 \\u09b8\\u09bf\\u0999\\u09cd\\u0995\"]', '৳ ৩,৫০০+', '5', '0', '1', '2026-09-19 00:37:46', '2026-09-19 00:37:46'),
('6', '৬. প্রফেশনাল ভয়েস ওভার ও অডিও প্রোডাকশন', 'Voice Over & Audio Production', 'voice-over-audio-production', 'অডিও ও ডাবিং', 'amber', 'audio', 'টিভি/ডিজিটাল বিজ্ঞাপনের জন্য স্পষ্ট ও আকর্ষণীয় ভয়েস ওভার, বাংলা ও ইংরেজি ডাবিং, স্টুডিও সাউন্ড ক্লিনিং, নয়েজ রিমুভাল ও পডকাস্ট অডিও মাস্টারিং।', NULL, '[\"\\u09ac\\u09be\\u09a3\\u09bf\\u099c\\u09cd\\u09af\\u09bf\\u0995 \\u09ac\\u09bf\\u099c\\u09cd\\u099e\\u09be\\u09aa\\u09a8\\u09c7\\u09b0 \\u09ad\\u09af\\u09bc\\u09c7\\u09b8\\u0993\\u09ad\\u09be\\u09b0 \\u0993 \\u09b8\\u09cd\\u099f\\u09cb\\u09b0\\u09bf\\u099f\\u09c7\\u09b2\\u09bf\\u0982\",\"Adobe Audition \\u09b8\\u09cd\\u099f\\u09c1\\u09a1\\u09bf\\u0993 \\u09a8\\u09af\\u09bc\\u09c7\\u099c \\u0995\\u09cd\\u09b2\\u09bf\\u09a8\\u09bf\\u0982 \\u0993 EQ\",\"\\u09aa\\u09a1\\u0995\\u09be\\u09b8\\u09cd\\u099f \\u0993 \\u09a1\\u09be\\u09ac\\u09bf\\u0982 \\u09aa\\u09cd\\u09b0\\u099c\\u09c7\\u0995\\u09cd\\u099f\\u09c7\\u09b0 \\u0995\\u09cd\\u09b0\\u09bf\\u09b8\\u09cd\\u099f\\u09be\\u09b2 \\u0995\\u09cd\\u09b2\\u09bf\\u09df\\u09be\\u09b0 \\u09a1\\u09c7\\u09b2\\u09bf\\u09ad\\u09be\\u09b0\\u09bf\"]', '৳ ২,০০০+', '6', '0', '1', '2026-09-19 00:37:46', '2026-09-19 00:37:46'),
('7', '৭. ক্লায়েন্ট ইংলিশ ও বিজনেস কনটেন্ট রাইটিং', 'Client English & Business Content Writing', 'client-english-business-content', 'কনটেন্ট ও বিজনেস', 'emerald', 'content', 'বিদেশি বায়ারদের সাথে প্রফেশনাল বিজনেস কমিউনিকেশন হ্যান্ডলিং, হাই-কনভার্টিং প্রপোজাল ও পিচ ডেক তৈরি, এসইও ব্লগ আর্টিকেল ও ওয়েবসাইট কনটেন্ট রাইটিং।', NULL, '[\"\\u0989\\u0987\\u09a8\\u09bf\\u0982 \\u0995\\u09cd\\u09b2\\u09be\\u09af\\u09bc\\u09c7\\u09a8\\u09cd\\u099f \\u09aa\\u09cd\\u09b0\\u09aa\\u09cb\\u099c\\u09be\\u09b2 \\u0993 \\u09ac\\u09bf\\u099c\\u09a8\\u09c7\\u09b8 \\u09aa\\u09bf\\u099a \\u09b0\\u09be\\u0987\\u099f\\u09bf\\u0982\",\"\\u098f\\u09b8\\u0987\\u0993 \\u0985\\u09aa\\u09cd\\u099f\\u09bf\\u09ae\\u09be\\u0987\\u099c\\u09a1 \\u09ac\\u09cd\\u09b0\\u09cd\\u09af\\u09be\\u09a8\\u09cd\\u09a1 \\u0995\\u09a8\\u099f\\u09c7\\u09a8\\u09cd\\u099f \\u0993 \\u0995\\u09aa\\u09bf\\u09b0\\u09be\\u0987\\u099f\\u09bf\\u0982\",\"\\u0986\\u09a8\\u09cd\\u09a4\\u09b0\\u09cd\\u099c\\u09be\\u09a4\\u09bf\\u0995 \\u09ae\\u09be\\u09b0\\u09cd\\u0995\\u09c7\\u099f\\u09aa\\u09cd\\u09b2\\u09c7\\u09b8 \\u0993 \\u0987\\u09ae\\u09c7\\u0987\\u09b2 \\u09a1\\u09cd\\u09b0\\u09be\\u09ab\\u099f\\u09bf\\u0982 \\u09b8\\u09b9\\u09be\\u09df\\u09a4\\u09be\"]', '৳ ২,০০০+', '7', '0', '1', '2026-09-19 00:37:46', '2026-09-19 00:37:46');

-- --------------------------------------------------------
-- Structure for table `site_settings`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `site_settings`;
CREATE TABLE `site_settings` (
  `id` bigint(20) UNSIGNED NOT NULL AUTO_INCREMENT,
  `key` varchar(255) NOT NULL,
  `value` longtext DEFAULT NULL,
  `group` varchar(255) NOT NULL DEFAULT 'general',
  `created_at` timestamp DEFAULT NULL,
  `updated_at` timestamp DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `site_settings_key_unique` (`key`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Dumping data for table `site_settings` (188 rows)

INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES
('1', 'minimum_payout_amount', '200.00', 'payout', '2026-09-01 13:10:59', '2026-09-02 19:42:43'),
('2', 'usd_to_bdt_rate', '120.00', 'general', '2026-09-01 13:10:59', '2026-09-01 13:10:59'),
('3', 'smtp_host', 'smtp-relay.brevo.com', 'general', '2026-09-01 13:10:59', '2026-09-01 13:10:59'),
('4', 'smtp_port', '587', 'general', '2026-09-01 13:10:59', '2026-09-01 13:10:59'),
('5', 'smtp_username', 'b75ed7001@smtp-brevo.com', 'general', '2026-09-01 13:10:59', '2026-09-01 13:10:59'),
('6', 'smtp_password', 'bskDbwdDmMw8avw', 'general', '2026-09-01 13:10:59', '2026-09-01 13:10:59'),
('7', 'smtp_encryption', 'tls', 'general', '2026-09-01 13:10:59', '2026-09-01 13:10:59'),
('8', 'mail_from_address', 'b75ed7001@smtp-brevo.com', 'general', '2026-09-01 13:10:59', '2026-09-01 13:10:59'),
('9', 'mail_from_name', 'Morning-IT', 'general', '2026-09-01 13:10:59', '2026-09-01 13:10:59'),
('10', 'hero_rating_count', '12+ Reviews on Google & Facebook', 'general', '2026-09-01 14:13:35', '2026-09-01 14:13:35'),
('11', 'hero_rating_score', '4.9', 'general', '2026-09-01 14:13:35', '2026-09-01 14:13:35'),
('12', 'hero_badge_text', 'ADMISSION OPEN — 2026-27', 'general', '2026-09-01 14:25:35', '2026-09-01 14:25:35'),
('13', 'whatsapp_welcome_message', 'Hello Morning-IT! I want to know more about course admissions, fees and curriculum.', 'general', '2026-09-01 14:25:35', '2026-09-01 14:25:35'),
('14', 'section_feedback_enabled', '0', 'general', '2026-09-01 14:28:57', '2026-09-17 12:46:48'),
('15', 'section_success_enabled', '0', 'general', '2026-09-01 14:36:18', '2026-09-17 12:46:48'),
('16', 'site_phone', '+880 1707-240307', 'footer', '2026-09-01 14:59:50', '2026-09-18 23:22:04'),
('17', 'site_whatsapp', '8801707240307', 'general', '2026-09-01 14:59:50', '2026-09-01 14:59:50'),
('18', 'social_whatsapp', 'https://wa.me/8801707240307', 'footer', '2026-09-01 14:59:50', '2026-09-18 23:21:01'),
('19', 'site_website', 'https://mitlance.com', 'footer', '2026-09-01 14:59:50', '2026-09-18 23:22:04'),
('20', 'site_email', 'support@morning-it.com', 'footer', '2026-09-01 14:59:50', '2026-09-18 23:22:04'),
('21', 'role_permissions', '{\"manager\":{\"view_students\":true,\"view_admissions\":true,\"view_invoices\":false,\"view_expenses\":false,\"manage_live_classes\":true,\"manage_tasks\":true,\"review_task_proofs\":true,\"view_payouts\":false,\"manage_support_tickets\":true,\"manage_newsletter\":false,\"manage_cms\":false,\"manage_payments\":false,\"manage_smtp\":false},\"instructor\":{\"view_students\":false,\"view_admissions\":false,\"view_invoices\":false,\"view_expenses\":false,\"manage_live_classes\":true,\"manage_tasks\":true,\"review_task_proofs\":false,\"view_payouts\":false,\"manage_support_tickets\":false,\"manage_newsletter\":false,\"manage_cms\":false,\"manage_payments\":false,\"manage_smtp\":false}}', 'security', '2026-09-01 18:45:16', '2026-09-01 18:45:16'),
('22', 'kothasender_enabled', '1', 'whatsapp', '2026-09-02 16:09:31', '2026-09-02 16:09:31'),
('23', 'kothasender_api_key', 'b383ea226cc63b0afea9e0900aec16cd77ce5ac6ba805427', 'whatsapp', '2026-09-02 16:09:31', '2026-09-02 16:09:31'),
('24', 'kothasender_sender_number', '+8801707240307', 'whatsapp', '2026-09-02 16:09:31', '2026-09-02 16:09:31'),
('25', 'kothasender_notify_admission', '1', 'whatsapp', '2026-09-02 16:09:31', '2026-09-02 16:09:31'),
('26', 'kothasender_notify_invoice', '1', 'whatsapp', '2026-09-02 16:09:31', '2026-09-02 16:09:31'),
('27', 'kothasender_notify_live_class', '1', 'whatsapp', '2026-09-02 16:09:32', '2026-09-02 16:09:32'),
('28', 'kothasender_notify_payout', '1', 'whatsapp', '2026-09-02 16:09:32', '2026-09-02 16:09:32'),
('29', 'about_hero_enabled', '1', 'sections', '2026-09-17 12:36:46', '2026-09-17 12:37:19'),
('30', 'about_mission_vision_enabled', '1', 'sections', '2026-09-17 12:36:51', '2026-09-17 12:36:51'),
('31', 'site_name', 'Morning-IT', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('32', 'site_slogan', 'IT\'S NOT OVER TILL IT\'S OVER', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('33', 'site_address', 'Morning-IT Campus, Chapainawabganj Sadar, Rajshahi Division, Bangladesh', 'footer', '2026-09-17 12:46:48', '2026-09-18 23:22:04'),
('34', 'social_facebook', 'https://facebook.com/morningitbd', 'footer', '2026-09-17 12:46:48', '2026-09-18 23:21:01'),
('35', 'social_youtube', 'https://youtube.com/@morningit', 'footer', '2026-09-17 12:46:48', '2026-09-18 23:21:01'),
('36', 'social_linkedin', 'https://linkedin.com/company/morning-its', 'footer', '2026-09-17 12:46:48', '2026-09-18 23:22:05'),
('37', 'social_instagram', 'https://instagram.com/morningitbd', 'footer', '2026-09-17 12:46:48', '2026-09-18 23:21:01'),
('38', 'social_telegram', 'https://t.me/morningit', 'footer', '2026-09-17 12:46:48', '2026-09-18 23:21:01'),
('39', 'footer_credit_name', 'Developed by DiGi Invention Agency', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('40', 'footer_credit_url', 'https://www.digiinvention.com', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('41', 'hero_headline_1', 'Looking For', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('42', 'hero_headline_2', 'Best IT Course', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('43', 'hero_headline_3', 'In Rajshahi, Chapainawabganj?', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('44', 'hero_subtitle', 'Master in-demand freelancing & IT skills in Chapainawabganj Sadar & Online from Morning-IT with 100% practical project training.', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('45', 'hero_image_url', '/images/hero-real-students.jpg', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('46', 'sec2_tagline', 'WE ARE PROVIDING', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('47', 'sec2_title', 'Offline & Online Courses With Lab Practice', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('48', 'sec2_desc', 'Join our physical workstation labs in Chapainawabganj Sadar or join remotely via live interactive mentor classes with 24/7 student support desk.', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('49', 'sec2_image_url', '/images/offline-class.jpg', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('50', 'about_stat_1_number', '2400+', 'general', '2026-09-17 12:46:48', '2026-09-17 12:56:18');
INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES
('51', 'about_stat_1_label', 'Students Trained', 'general', '2026-09-17 12:46:48', '2026-09-17 12:56:19'),
('52', 'about_stat_2_number', '98%', 'general', '2026-09-17 12:46:48', '2026-09-17 12:56:19'),
('53', 'about_stat_2_label', 'Placement Success', 'general', '2026-09-17 12:46:48', '2026-09-17 12:56:19'),
('54', 'about_stat_3_number', '2400+', 'general', '2026-09-17 12:46:48', '2026-09-17 12:56:19'),
('55', 'about_stat_3_label', 'Successful Graduates', 'general', '2026-09-17 12:46:48', '2026-09-17 12:56:19'),
('56', 'about_stat_4_number', '24/7', 'general', '2026-09-17 12:46:48', '2026-09-17 12:56:19'),
('57', 'about_stat_4_label', 'Mentor Support', 'general', '2026-09-17 12:46:48', '2026-09-17 12:56:19'),
('58', 'about_hero_badge', 'ABOUT MORNING-IT', 'general', '2026-09-17 12:46:48', '2026-09-17 12:56:19'),
('59', 'about_hero_title', 'Empowering Next-Gen Tech Talent in', 'general', '2026-09-17 12:46:48', '2026-09-17 12:56:19'),
('60', 'about_hero_title_highlight', 'Chapainawabganj', 'general', '2026-09-17 12:46:48', '2026-09-17 12:56:19'),
('61', 'about_hero_subtitle', 'Morning-IT is a premier IT training institute & digital agency providing hands-on project mentoring, international freelancing training, and digital solutions.', 'general', '2026-09-17 12:46:48', '2026-09-17 12:56:19'),
('62', 'about_motto', 'IT\'S NOT OVER TILL IT\'S OVER', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('63', 'about_story', 'Morning-IT was founded in Chapainawabganj with a bold mission: to empower local youth with world-class tech skills and connect them directly with high-paying international freelancing and remote tech careers.', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('64', 'about_mission', 'To provide 100% practical, project-based IT training and build a thriving tech ecosystem in Rajshahi division.', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('65', 'about_vision', 'To transform Chapainawabganj into a leading freelancing and software development hub in North Bengal.', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('66', 'contact_hours', 'Saturday to Thursday: 09:00 AM - 09:00 PM (Friday Closed)', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('67', 'contact_emergency', '+880 1711-000000 (Admissions Hotline)', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('68', 'mail_mailer', 'smtp', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('69', 'mail_host', 'smtp-relay.brevo.com', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('70', 'mail_port', '587', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('71', 'mail_username', 'b75ed7001@smtp-brevo.com', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('72', 'mail_password', 'bskDbwdDmMw8avw', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('73', 'mail_encryption', 'tls', 'general', '2026-09-17 12:46:48', '2026-09-17 12:46:48'),
('74', 'about_campus_image', '/images/offline-class.jpg', 'general', '2026-09-17 12:56:19', '2026-09-17 12:56:19'),
('75', 'about_campus_badge', 'CAMPUS LAB FACILITY', 'general', '2026-09-17 12:56:19', '2026-09-17 12:56:19'),
('76', 'about_campus_tag', 'CAMPUS & INFRASTRUCTURE', 'general', '2026-09-17 12:56:19', '2026-09-17 12:56:19'),
('77', 'about_campus_title', 'Modern Practical Computer Lab in Chapainawabganj Sadar', 'general', '2026-09-17 12:56:19', '2026-09-17 13:02:20'),
('78', 'about_campus_desc', 'Equipped with high-spec workstations, dual fiber broadband, and dedicated mentor desks for live hands-on practice.', 'general', '2026-09-17 12:56:19', '2026-09-17 12:56:19'),
('79', 'about_campus_feat_1_title', 'Individual High-Spec PCs', 'general', '2026-09-17 12:56:19', '2026-09-17 12:56:19'),
('80', 'about_campus_feat_1_desc', 'Dedicated machine per student', 'general', '2026-09-17 12:56:19', '2026-09-17 12:56:19'),
('81', 'about_campus_feat_2_title', '24/7 Power & Dual Fiber', 'general', '2026-09-17 12:56:19', '2026-09-17 12:56:19'),
('82', 'about_campus_feat_2_desc', 'Zero interruption in classes', 'general', '2026-09-17 12:56:19', '2026-09-17 12:56:19'),
('83', 'about_campus_feat_3_title', '1-on-1 Mentor Desk', 'general', '2026-09-17 12:56:19', '2026-09-17 12:56:19'),
('84', 'about_campus_feat_3_desc', 'Live offline problem-solving', 'general', '2026-09-17 12:56:19', '2026-09-17 12:56:19'),
('85', 'about_campus_feat_4_title', 'Live Google Meet Hub', 'general', '2026-09-17 12:56:19', '2026-09-17 12:56:19'),
('86', 'about_campus_feat_4_desc', 'Simultaneous remote sessions', 'general', '2026-09-17 12:56:19', '2026-09-17 12:56:19'),
('87', 'services_hero_badge', 'MORNING-IT DIGITAL AGENCY & CREATIVE FIRM', 'general', '2026-09-17 13:02:20', '2026-09-17 13:02:20'),
('88', 'services_hero_title_prefix', 'বিজনেস গ্রোথের জন্য প্রিমিয়াম', 'general', '2026-09-17 13:02:20', '2026-09-17 13:02:20'),
('89', 'services_hero_title_highlight', '৬টি স্পেশালাইজড ক্রিয়েটিভ সার্ভিস', 'general', '2026-09-17 13:02:20', '2026-09-17 13:02:20'),
('90', 'services_hero_subtitle', 'ব্র্যান্ডের লোগো ডিজাইন ও UI/UX থেকে শুরু করে ডিজিটাল মার্কেটিং, কমার্শিয়াল ভিডিও, ভয়েস ওভার এবং আন্তর্জাতিক বিজনেস কনটেন্ট—আপনার ব্যবসার সব ডিজিটাল সমাধান এক ছাদের নিচে।', 'general', '2026-09-17 13:02:20', '2026-09-17 13:02:20'),
('91', 'services_stat_1_number', '৩৫০+', 'general', '2026-09-17 13:02:20', '2026-09-17 13:04:56'),
('92', 'services_stat_1_label', 'প্রজেক্ট সম্পন্ন', 'general', '2026-09-17 13:02:20', '2026-09-17 13:02:20'),
('93', 'services_stat_2_number', '১০০%', 'general', '2026-09-17 13:02:20', '2026-09-17 13:02:20'),
('94', 'services_stat_2_label', 'কাস্টম কোয়ালিটি গ্যারান্টি', 'general', '2026-09-17 13:02:20', '2026-09-17 13:02:20'),
('95', 'services_stat_3_number', '৪.৯', 'general', '2026-09-17 13:02:20', '2026-09-17 13:02:20'),
('96', 'services_stat_3_label', 'ক্লায়েন্ট সন্তুষ্টি', 'general', '2026-09-17 13:02:20', '2026-09-17 13:02:20'),
('97', 'services_stat_4_number', '২৪/৭', 'general', '2026-09-17 13:02:20', '2026-09-17 13:02:20'),
('98', 'services_stat_4_label', 'সরাসরি এজেন্সি সাপোর্ট', 'general', '2026-09-17 13:02:20', '2026-09-17 13:02:20'),
('99', 'services_hero_cta_1_text', 'সার্ভিসসমূহ দেখুন ↓', 'general', '2026-09-17 13:02:20', '2026-09-17 13:02:20'),
('100', 'services_hero_cta_1_url', '#services_grid', 'general', '2026-09-17 13:02:20', '2026-09-17 13:02:20');
INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES
('101', 'services_hero_cta_2_text', 'সরাসরি ইনকোয়ারি পাঠান →', 'general', '2026-09-17 13:02:20', '2026-09-17 13:02:20'),
('102', 'services_hero_cta_2_url', '#consultation', 'general', '2026-09-17 13:02:20', '2026-09-17 13:02:20'),
('103', 'services_hero_whatsapp_text', 'WhatsApp ইনকোয়ারি', 'general', '2026-09-17 13:02:20', '2026-09-17 13:02:20'),
('104', 'contact_hero_badge', 'CAMPUS & ADMISSIONS SUPPORT', 'general', '2026-09-17 13:06:45', '2026-09-17 13:06:45'),
('105', 'contact_hero_title_prefix', 'Visit Our', 'general', '2026-09-17 13:06:45', '2026-09-17 13:06:45'),
('106', 'contact_hero_city', 'Chapainawabganj', 'general', '2026-09-17 13:06:45', '2026-09-17 13:08:34'),
('107', 'contact_hero_title_middle', 'Campus or', 'general', '2026-09-17 13:06:45', '2026-09-17 13:06:45'),
('108', 'contact_hero_title_highlight', 'Connect Online', 'general', '2026-09-17 13:06:45', '2026-09-17 13:06:45'),
('109', 'contact_hero_subtitle', 'ভর্তি আবেদন, লাইভ ক্লাস শিডিউল বা ডিজিটাল এজেন্সি সল্যুশন সম্পর্কিত যেকোনো তথ্যের জন্য সরাসরি যোগাযোগ করুন।', 'general', '2026-09-17 13:06:45', '2026-09-17 13:06:45'),
('110', 'contact_stat_1_value', '১০০%', 'general', '2026-09-17 13:06:45', '2026-09-17 13:08:34'),
('111', 'contact_stat_1_label', 'ইনস্ট্যান্ট রেসপন্স', 'general', '2026-09-17 13:06:45', '2026-09-17 13:06:45'),
('112', 'contact_stat_2_value', 'শনি–বৃহস্পতি', 'general', '2026-09-17 13:06:45', '2026-09-17 13:06:45'),
('113', 'contact_stat_2_label', 'সকাল ৯টা – রাত ৯টা', 'general', '2026-09-17 13:06:45', '2026-09-17 13:06:45'),
('114', 'contact_stat_3_value', 'সরাসরি', 'general', '2026-09-17 13:06:45', '2026-09-17 13:06:45'),
('115', 'contact_stat_3_label', 'হোয়াটসঅ্যাপ হটলাইন', 'general', '2026-09-17 13:06:45', '2026-09-17 13:06:45'),
('116', 'contact_stat_4_value', 'ফ্রি', 'general', '2026-09-17 13:06:45', '2026-09-17 13:06:45'),
('117', 'contact_stat_4_label', 'ক্যারিয়ার গাইডলাইন', 'general', '2026-09-17 13:06:45', '2026-09-17 13:06:45'),
('118', 'footer_description', '<strong>Morning-IT®</strong> is the prominent IT training institute and digital solutions firm based in <strong>Chapainawabganj Sadar, Bangladesh</strong>. Empowering students with project-based freelancing skills and helping local enterprises grow online.', 'footer', '2026-09-17 13:13:42', '2026-09-18 23:22:04'),
('119', 'footer_courses_enabled', '0', 'footer', '2026-09-17 13:13:42', '2026-09-18 23:22:04'),
('120', 'footer_courses_title', 'Course Details', 'footer', '2026-09-17 13:13:42', '2026-09-18 23:22:04'),
('121', 'flagship_skills_title', '৬টি হাই-ইনকাম স্কিল + আন্তর্জাতিক মার্কেটপ্লেস ও ডিরেক্ট ক্লায়েন্ট অনবোর্ডিং', 'general', '2026-09-17 13:24:31', '2026-09-17 13:33:01'),
('122', 'flagship_badge_admission', 'সরাসরি ভর্তি চলছে', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('123', 'flagship_badge_duration', '১ বছর (১২ মাস)', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('124', 'flagship_badge_rating', '4.9 (২,৪০০+ সফল শিক্ষার্থী)', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('125', 'flagship_image_url', '/images/course-graphic-design-3d.jpg', 'general', '2026-09-17 13:24:31', '2026-09-17 13:33:01'),
('126', 'flagship_image_badge', 'CHAPAINAWABGANJ CAMPUS + ONLINE LIVE', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('127', 'flagship_image_title', 'মর্নিং-আইটি সদর ল্যাব ও লাইভ মেন্টরশিপ', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('128', 'flagship_image_desc', 'ফ্রি কম্পিউটার স্টেশন, দ্রুতগতির ইন্টারনেট ও আজীবন সাপোর্ট।', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('129', 'flagship_skill_1_title', 'লোগো ও ব্র্যান্ড আইডেন্টিটি', 'general', '2026-09-17 13:24:31', '2026-09-17 13:33:01'),
('130', 'flagship_skill_1_desc', 'Adobe Illustrator, Vector Crafting', 'general', '2026-09-17 13:24:31', '2026-09-17 13:33:01'),
('131', 'flagship_skill_2_title', 'গ্রাফিক ডিজাইন ও UI/UX', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('132', 'flagship_skill_2_desc', 'Photoshop, Figma, Brand Assets', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('133', 'flagship_skill_3_title', 'ডিজিটাল মার্কেটিং ও অ্যাডস', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('134', 'flagship_skill_3_desc', 'Meta Ads, Google Ads, SEO Funnel', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('135', 'flagship_skill_4_title', 'ভিডিও এডিটিং ও মোশন', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('136', 'flagship_skill_4_desc', 'Premiere Pro, After Effects, Reels', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('137', 'flagship_skill_5_title', 'ভয়েস ওভার ও অডিও প্রোডাকশন', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('138', 'flagship_skill_5_desc', 'Adobe Audition, Commercial Dubbing', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('139', 'flagship_skill_6_title', 'বেসিক ও স্পোকেন ইংলিশ', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('140', 'flagship_skill_6_desc', 'Client Communication, Proposal Writing', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('141', 'flagship_fee', '৳ ২১,০০০', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('142', 'flagship_fee_duration', '/ ১২ মাস (১ বছর সম্পূর্ণ কোর্স)', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('143', 'flagship_cta_text', 'Pay Now (ফি ৳ ২১,০০০) →', 'general', '2026-09-17 13:24:31', '2026-09-17 13:24:31'),
('144', 'scholarship_badge_ribbon', 'SPECIAL ADMISSION', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('145', 'scholarship_media_type', 'video', 'general', '2026-09-17 13:33:01', '2026-09-17 13:39:19'),
('146', 'scholarship_media_video', '/videos/sample-course-motion.mp4', 'general', '2026-09-17 13:33:01', '2026-09-17 13:39:19'),
('147', 'scholarship_media_image', '/images/course-motion-graphics-sample.jpg', 'general', '2026-09-17 13:33:01', '2026-09-17 13:39:19'),
('148', 'scholarship_badge_open', 'ADMISSION OPEN', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('149', 'scholarship_program_tag', 'Flagship Master Program', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('150', 'scholarship_program_title', 'All In One Freelancing Course (৬-ইন-১)', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01');
INSERT INTO `site_settings` (`id`, `key`, `value`, `group`, `created_at`, `updated_at`) VALUES
('151', 'scholarship_fee', '৳ ২১,০০০', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('152', 'scholarship_fee_period', '/ ১ বছর সম্পূর্ণ কোর্স', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('153', 'scholarship_highlight_text', 'ল্যাব + অনলাইন লাইভ + মেন্টরশিপ', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('154', 'scholarship_highlight_badge', 'ভর্তি চলছে', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('155', 'scholarship_heading_tag', 'মর্নিং-আইটি ফ্ল্যাগশিপ ক্যারিয়ার প্রোগ্রাম', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('156', 'scholarship_heading_title', 'একটি কমপ্লিট কোর্সেই শিখুন ফ্রিল্যান্সিংয়ের টপ ৬টি স্কিল', 'general', '2026-09-17 13:33:01', '2026-09-17 13:39:19'),
('157', 'scholarship_heading_desc', 'লোগো ডিজাইন, গ্রাফিক্স ডিজাইন, ডিজিটাল মার্কেটিং, ভিডিও এডিটিং, ভয়েস ওভার এবং ক্লায়েন্ট কমিউনিকেশনের জন্য বেসিক ইংলিশের সম্পূর্ণ প্র্যাকটিক্যাল কোর্স।', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('158', 'scholarship_check_1', '১০০% প্র্যাকটিক্যাল লাইভ প্রজেক্ট', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('159', 'scholarship_check_2', 'দৈনিক ল্যাব স্টেশন ও ওয়াইফাই এক্সেস', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('160', 'scholarship_check_3', '১-টু-১ ডিরেক্ট মেন্টর সাপোর্ট', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('161', 'scholarship_check_4', 'ভেরিফাইড ইনস্টিটিউট সার্টিফিকেট', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('162', 'scholarship_btn_primary_text', 'Pay Now (ভর্তি হন) →', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('163', 'scholarship_btn_primary_url', '/courses#enrollNow', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('164', 'scholarship_btn_secondary_text', 'সিলেবাস ও বিস্তারিত দেখুন', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('165', 'scholarship_btn_secondary_url', '/courses', 'general', '2026-09-17 13:33:01', '2026-09-17 13:33:01'),
('166', 'core_skills_badge', '৬-ইন-১ ফ্ল্যাগশিপ প্রোগ্রাম', 'general', '2026-09-17 13:39:19', '2026-09-17 13:47:24'),
('167', 'core_skills_title', 'যে ৬টি স্কিল আপনি শিখবেন', 'general', '2026-09-17 13:39:19', '2026-09-17 13:47:24'),
('168', 'core_skills_desc', 'ফ্রিল্যান্সিং মার্কেটপ্লেসে সফল ক্যারিয়ার গড়তে প্রয়োজনীয় সব মেজর স্কিল একটি পরিপূর্ণ কোর্সে সাজানো হয়েছে।', 'general', '2026-09-17 13:39:19', '2026-09-17 13:39:19'),
('169', 'core_skills_btn_text', 'সিলেবাস ও বিস্তারিত দেখুন →', 'general', '2026-09-17 13:39:19', '2026-09-17 13:39:19'),
('170', 'core_skills_btn_url', '/courses/all-in-one-freelancing-course', 'general', '2026-09-17 13:39:19', '2026-09-17 13:39:19'),
('171', 'core_skills_list', '[{\"title\":\"লোগো ডিজাইন\",\"subtitle\":\"Illustrator, Vector Logo\",\"icon\":\"logo\",\"color\":\"pink\",\"url\":\"\\/courses\\/all-in-one-freelancing-course\"},{\"title\":\"গ্রাফিক ও UI ডিজাইন\",\"subtitle\":\"Photoshop, Figma UI\",\"icon\":\"design\",\"color\":\"blue\",\"url\":\"\\/courses\\/all-in-one-freelancing-course\"},{\"title\":\"ডিজিটাল মার্কেটিং\",\"subtitle\":\"SEO, Meta & Google Ads\",\"icon\":\"marketing\",\"color\":\"emerald\",\"url\":\"\\/courses\\/all-in-one-freelancing-course\"},{\"title\":\"ভিডিও এডিটিং\",\"subtitle\":\"Premiere Pro, After Effects\",\"icon\":\"video\",\"color\":\"purple\",\"url\":\"\\/courses\\/all-in-one-freelancing-course\"},{\"title\":\"ভয়েস ওভার ও অডিও\",\"subtitle\":\"Audition, Script Dubbing\",\"icon\":\"audio\",\"color\":\"amber\",\"url\":\"\\/courses\\/all-in-one-freelancing-course\"},{\"title\":\"বেসিক ও স্পোকেন ইংলিশ\",\"subtitle\":\"Client Communication\",\"icon\":\"english\",\"color\":\"green\",\"url\":\"\\/courses\\/all-in-one-freelancing-course\"}]', 'general', '2026-09-17 13:39:19', '2026-09-17 13:47:24'),
('172', 'partners_title', 'Working With', 'general', '2026-09-17 13:47:24', '2026-09-17 13:51:45'),
('173', 'partners_subtitle', 'Trusted by international freelancing marketplaces, tech platforms & partner networks', 'general', '2026-09-17 13:47:24', '2026-09-17 13:51:45'),
('174', 'partners_list', '[{\"name\":\"Mitlance\",\"badge\":\"Our Platform\",\"badge_color\":\"indigo\",\"preset\":\"mitlance\",\"logo_url\":\"\\/images\\/mitlance-logo.png\",\"url\":\"https:\\/\\/mitlance.com\"},{\"name\":\"Upwork\",\"badge\":\"\",\"badge_color\":\"emerald\",\"preset\":\"upwork\",\"logo_url\":\"\",\"url\":\"https:\\/\\/www.upwork.com\"},{\"name\":\"fiverr.\",\"badge\":\"\",\"badge_color\":\"emerald\",\"preset\":\"fiverr\",\"logo_url\":\"\",\"url\":\"https:\\/\\/www.fiverr.com\"},{\"name\":\"Freelancer\",\"badge\":\"\",\"badge_color\":\"cyan\",\"preset\":\"freelancer\",\"logo_url\":\"\",\"url\":\"https:\\/\\/www.freelancer.com\"},{\"name\":\"Meta\",\"badge\":\"\",\"badge_color\":\"blue\",\"preset\":\"meta\",\"logo_url\":\"\",\"url\":\"https:\\/\\/www.meta.com\"},{\"name\":\"Google Ads\",\"badge\":\"\",\"badge_color\":\"amber\",\"preset\":\"google_ads\",\"logo_url\":\"\",\"url\":\"https:\\/\\/ads.google.com\"},{\"name\":\"YouTube\",\"badge\":\"\",\"badge_color\":\"red\",\"preset\":\"youtube\",\"logo_url\":\"\",\"url\":\"https:\\/\\/www.youtube.com\"}]', 'home', '2026-09-17 13:47:24', '2026-09-17 13:51:56'),
('175', 'flagship_slides', '[\"\\/images\\/course-graphic-design-3d.jpg\",\"\\/images\\/seminar-logo-design.jpg\",\"\\/images\\/seminar-digital-marketing.jpg\",\"\\/images\\/hero-real-students.jpg\"]', 'home', '2026-09-18 20:12:21', '2026-09-18 20:12:21'),
('176', 'flagship_slideshow_interval', '4000', 'home', '2026-09-18 20:12:21', '2026-09-18 20:12:21'),
('177', 'social_twitter', NULL, 'footer', '2026-09-18 23:21:01', '2026-09-18 23:22:05'),
('178', 'custom_social_links', '[]', 'footer', '2026-09-18 23:31:53', '2026-09-18 23:31:56'),
('179', 'google_analytics_enabled', '0', 'analytics', '2026-09-18 23:36:53', '2026-09-19 00:18:39'),
('180', 'google_analytics_id', 'G-MORN999999', 'analytics', '2026-09-18 23:36:53', '2026-09-19 00:18:39'),
('181', 'google_tag_manager_enabled', '1', 'analytics', '2026-09-18 23:36:53', '2026-09-19 00:18:39'),
('182', 'google_tag_manager_id', 'GTM-PRO8888', 'analytics', '2026-09-18 23:36:53', '2026-09-19 00:18:39'),
('183', 'google_search_console_enabled', '1', 'analytics', '2026-09-18 23:36:53', '2026-09-19 00:18:39'),
('184', 'google_search_console_token', 'google-site-verification=XYZ_SECRET_99', 'analytics', '2026-09-18 23:36:53', '2026-09-19 00:18:39'),
('185', 'facebook_pixel_enabled', '0', 'analytics', '2026-09-18 23:36:53', '2026-09-19 00:18:39'),
('186', 'facebook_pixel_id', '987654321098765', 'analytics', '2026-09-18 23:36:53', '2026-09-19 00:18:39'),
('187', 'tracking_exclude_admin', '1', 'analytics', '2026-09-18 23:36:53', '2026-09-19 00:09:57'),
('188', 'flagship_skills_list', '[{\"title\":\"লোগো ও ব্র্যান্ড আইডেন্টিটি\",\"subtitle\":\"Adobe Illustrator, Vector Crafting\",\"icon\":\"logo\",\"color\":\"pink\"},{\"title\":\"গ্রাফিক ডিজাইন ও UI\\/UX\",\"subtitle\":\"Photoshop, Figma, Brand Assets\",\"icon\":\"design\",\"color\":\"blue\"},{\"title\":\"ডিজিটাল মার্কেটিং ও অ্যাডস\",\"subtitle\":\"Meta Ads, Google Ads, SEO Funnel\",\"icon\":\"marketing\",\"color\":\"emerald\"},{\"title\":\"ভিডিও এডিটিং ও মোশন\",\"subtitle\":\"Premiere Pro, After Effects, Reels\",\"icon\":\"video\",\"color\":\"purple\"},{\"title\":\"ভয়েস ওভার ও অডিও প্রোডাকশন\",\"subtitle\":\"Adobe Audition, Commercial Dubbing\",\"icon\":\"audio\",\"color\":\"amber\"},{\"title\":\"বেসিক ও স্পোকেন ইংলিশ\",\"subtitle\":\"Client Communication, Proposal Writing\",\"icon\":\"english\",\"color\":\"green\"}]', 'home', '2026-09-19 01:00:55', '2026-09-19 01:02:26');

SET FOREIGN_KEY_CHECKS = 1;
COMMIT;
