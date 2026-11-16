<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\LiveClassController;
use App\Http\Controllers\MicroJobController;
use App\Http\Controllers\StudentWalletController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\AuthController;

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminLiveClassController;
use App\Http\Controllers\Admin\AdminJobSubmissionController;
use App\Http\Controllers\Admin\AdminPayoutController;
use App\Http\Controllers\Admin\AdminMicroJobController;

/*
|--------------------------------------------------------------------------
| Web Routes — Morning-IT Platform
|--------------------------------------------------------------------------
*/

// Institutional Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about-us', [PageController::class, 'about'])->name('about');
Route::redirect('/about', '/about-us');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/training', [PageController::class, 'training'])->name('training');
Route::redirect('/our-students', '/', 301);
Route::get('/instructors', [PageController::class, 'instructors'])->name('instructors');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');
Route::post('/newsletter/subscribe', [\App\Http\Controllers\NewsletterController::class, 'subscribe'])->name('newsletter.subscribe');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');

// Course Catalog
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{slug}', [CourseController::class, 'show'])->name('courses.show');
Route::post('/courses/{slug}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');

// UddoktaPay Payment Gateway Online Routes
Route::post('/uddoktapay/initiate/{slug?}', [\App\Http\Controllers\UddoktapayController::class, 'initiate'])->name('uddoktapay.initiate');
Route::get('/uddoktapay/success', [\App\Http\Controllers\UddoktapayController::class, 'success'])->name('uddoktapay.success');
Route::get('/uddoktapay/cancel', [\App\Http\Controllers\UddoktapayController::class, 'cancel'])->name('uddoktapay.cancel');
Route::post('/uddoktapay/webhook', [\App\Http\Controllers\UddoktapayController::class, 'webhook'])->name('uddoktapay.webhook');

// Digital Verifiable & Printable Invoices
Route::get('/invoices/{invoice_no}', [\App\Http\Controllers\InvoiceController::class, 'show'])->name('invoices.show');
Route::get('/invoices/{invoice_no}/print', [\App\Http\Controllers\InvoiceController::class, 'print'])->name('invoices.print');

// Free Seminars & Live Masterclasses Hub
Route::get('/seminars', [LiveClassController::class, 'index'])->name('seminars.index');
Route::get('/seminars/{id}/join', [LiveClassController::class, 'join'])->name('seminars.join');
Route::get('/live-classes', [LiveClassController::class, 'index'])->name('live-classes.index');
Route::get('/live-classes/{id}/join', [LiveClassController::class, 'join'])->name('live-classes.join');

// Promotional Banner Click Tracker
Route::get('/banner/click/{id}', [\App\Http\Controllers\Admin\AdminPromotionalBannerController::class, 'click'])->name('banner.click');

// Notices & Academic News
Route::get('/notices', [NoticeController::class, 'index'])->name('notices.index');
Route::get('/notices/{slug}', [NoticeController::class, 'show'])->name('notices.show');

// Blog & Tech Tutorials
Route::get('/blog', [BlogController::class, 'index'])->name('blog.index');
Route::get('/blog/{slug}', [BlogController::class, 'show'])->name('blog.show');

// Server & NID Engine Diagnostics
Route::any('/check-server', function (\Illuminate\Http\Request $request) {
    $script = public_path('check_server.php');
    if (file_exists($script)) {
        require $script;
        exit;
    }
    return response('check_server.php not found in public directory', 404);
})->name('check-server');
Route::any('/check_server.php', function () {
    return redirect()->route('check-server');
});

// Micro Job Panel (Requires Login -> redirects to student micro jobs console)
Route::get('/micro-job-panel', function () {
    if (auth()->check()) {
        if (auth()->user()->role === 'admin' || auth()->user()->role === 'superadmin') {
            return redirect()->route('admin.dashboard');
        }
        return redirect()->route('student.tasks');
    }
    return redirect()->route('login')->with('info', 'Micro Job Panel-এ প্রবেশ করতে অনুগ্রহ করে প্রথমে আপনার অ্যাকাউন্টে লগইন অথবা রেজিস্ট্রেশন করুন।');
})->name('micro-job-panel');

Route::get('/microsoft-panel', function () {
    return redirect()->route('micro-job-panel');
})->name('microsoft-panel');

// Micro Jobs & Earning Board
Route::get('/micro-jobs', [MicroJobController::class, 'index'])->name('micro-jobs.index');
Route::get('/micro-jobs/{id}', [MicroJobController::class, 'show'])->name('micro-jobs.show');
Route::post('/micro-jobs/{id}/submit', [MicroJobController::class, 'submitProof'])
    ->middleware(['auth', 'throttle:15,1'])
    ->name('micro-jobs.submit');

// Authentication & Rate-limited Security Gateways
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])
    ->middleware(['throttle:10,1'])
    ->name('login.submit');
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])
    ->middleware(['throttle:6,1'])
    ->name('register.submit');
Route::post('/register/verify-nid', [AuthController::class, 'verifyNid'])
    ->middleware(['throttle:6,1'])
    ->name('register.verify-nid');
Route::get('/instructor/register', [AuthController::class, 'showInstructorRegister'])->name('instructor.register');
Route::post('/instructor/register', [AuthController::class, 'instructorRegister'])
    ->middleware(['throttle:6,1'])
    ->name('instructor.register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Password Reset Routes (Brevo OTP Powered - 1 Minute Strict Expiry)
Route::get('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLinkEmail'])
    ->middleware(['throttle:6,1'])
    ->name('password.email');
Route::get('/forgot-password/verify', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showVerifyForm'])->name('password.otp.verify');
Route::post('/forgot-password/verify', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'verifyOtp'])
    ->middleware(['throttle:10,1'])
    ->name('password.otp.submit');
Route::post('/forgot-password/resend', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'resendOtp'])
    ->middleware(['throttle:5,1'])
    ->name('password.otp.resend');
Route::get('/reset-password/{token}', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [\App\Http\Controllers\Auth\ResetPasswordController::class, 'reset'])
    ->middleware(['throttle:10,1'])
    ->name('password.update');

// Public Agency Service Order Form
Route::get('/services/order', [\App\Http\Controllers\ServiceOrderController::class, 'create'])->name('services.order');
Route::post('/services/order', [\App\Http\Controllers\ServiceOrderController::class, 'store'])
    ->middleware(['throttle:10,1'])
    ->name('services.order.store');

// Universal Smart Dashboard Redirect (Role-based: Admin -> Admin Dashboard, Instructor -> Instructor Dashboard, Client -> Client Portal, Student -> Student Dashboard)
Route::get('/dashboard', function () {
    if (!auth()->check()) {
        return redirect()->route('login');
    }
    if (auth()->user()->isAdmin() || auth()->user()->isManager()) {
        return redirect()->route('admin.dashboard');
    }
    if (auth()->user()->isInstructor()) {
        return redirect()->route('instructor.dashboard');
    }
    if (auth()->user()->isClient()) {
        return redirect()->route('client.dashboard');
    }
    return redirect()->route('student.dashboard');
})->name('dashboard');

// Authenticated Client Portal (Service Orders, Live Tracking & Direct Messaging with Admin)
Route::middleware(['auth'])->prefix('client')->name('client.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Client\ClientDashboardController::class, 'index'])->name('dashboard');
    Route::get('/orders/{order_number}', [\App\Http\Controllers\Client\ClientDashboardController::class, 'show'])->name('orders.show');
    Route::post('/orders/{order_number}/message', [\App\Http\Controllers\Client\ClientDashboardController::class, 'sendMessage'])->name('orders.message');
});

// Authenticated Student Portal (Donezo-style Modern Dashboard)
Route::middleware(['auth', 'student'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\StudentDashboardController::class, 'index'])->name('dashboard');
    Route::get('/tasks', [\App\Http\Controllers\StudentDashboardController::class, 'tasks'])->name('tasks');
    Route::post('/micro-jobs/{jobId}/blog-reading/start', [\App\Http\Controllers\Student\BlogReadingController::class, 'start'])
        ->middleware('throttle:10,1')
        ->name('blog-reading.start');
    Route::get('/blog-reading/{sessionId}', [\App\Http\Controllers\Student\BlogReadingController::class, 'show'])
        ->name('blog-reading.show');
    Route::post('/blog-reading/{sessionId}/heartbeat', [\App\Http\Controllers\Student\BlogReadingController::class, 'heartbeat'])
        ->middleware('throttle:30,1')
        ->name('blog-reading.heartbeat');
    Route::post('/blog-reading/{sessionId}/submit', [\App\Http\Controllers\Student\BlogReadingController::class, 'submit'])
        ->middleware('throttle:5,1')
        ->name('blog-reading.submit');
    Route::get('/live-classes', [\App\Http\Controllers\StudentDashboardController::class, 'liveClasses'])->name('live-classes');
    Route::get('/wallet', [StudentWalletController::class, 'index'])->name('wallet');
    Route::post('/payout-request', [StudentWalletController::class, 'requestPayout'])->name('payout.request');
    Route::post('/wallet/withdraw', [StudentWalletController::class, 'requestPayout'])->name('wallet.withdraw');
    Route::get('/submissions', [StudentWalletController::class, 'submissions'])->name('submissions');
    Route::get('/submissions/{id}/download', [StudentWalletController::class, 'downloadSubmissionDeliverable'])->name('submissions.download');
    Route::get('/push-subscriptions/public-key', [\App\Http\Controllers\Student\PushSubscriptionController::class, 'publicKey'])->name('push-subscriptions.public-key');
    Route::post('/push-subscriptions', [\App\Http\Controllers\Student\PushSubscriptionController::class, 'store'])
        ->middleware('throttle:10,1')
        ->name('push-subscriptions.store');
    Route::delete('/push-subscriptions', [\App\Http\Controllers\Student\PushSubscriptionController::class, 'destroy'])
        ->middleware('throttle:10,1')
        ->name('push-subscriptions.destroy');

    // Profile Settings & Avatar Creation
    Route::get('/settings', [\App\Http\Controllers\StudentSettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [\App\Http\Controllers\StudentSettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/avatar', [\App\Http\Controllers\StudentSettingsController::class, 'updateAvatar'])->name('settings.avatar');
    Route::post('/settings/password', [\App\Http\Controllers\StudentSettingsController::class, 'updatePassword'])->name('settings.password');

    // Help & Support Ticket Center
    Route::get('/support', [\App\Http\Controllers\SupportTicketController::class, 'index'])->name('support');
    Route::post('/support/ticket', [\App\Http\Controllers\SupportTicketController::class, 'store'])->name('support.store');

    // Student Affiliate & Client Leads Hub
    Route::get('/affiliate', [\App\Http\Controllers\StudentAffiliateController::class, 'index'])->name('affiliate.index');
    Route::post('/affiliate/lead', [\App\Http\Controllers\StudentAffiliateController::class, 'submitLead'])->name('affiliate.lead.submit');
    
    // Switch back to Admin when impersonating
    Route::get('/switch-back-to-admin', [\App\Http\Controllers\AuthController::class, 'returnToAdmin'])->name('return-to-admin');
});

// Authenticated Instructor Faculty Portal (Course Creation & Management)
Route::middleware(['auth', 'instructor'])->prefix('instructor')->name('instructor.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Instructor\InstructorDashboardController::class, 'index'])->name('dashboard');

    // Courses Management
    Route::get('/courses', [\App\Http\Controllers\Instructor\InstructorCourseController::class, 'index'])->name('courses.index');
    Route::get('/courses/create', [\App\Http\Controllers\Instructor\InstructorCourseController::class, 'create'])->name('courses.create');
    Route::post('/courses', [\App\Http\Controllers\Instructor\InstructorCourseController::class, 'store'])->name('courses.store');
    Route::get('/courses/{id}/edit', [\App\Http\Controllers\Instructor\InstructorCourseController::class, 'edit'])->name('courses.edit');
    Route::put('/courses/{id}', [\App\Http\Controllers\Instructor\InstructorCourseController::class, 'update'])->name('courses.update');
});

// Authenticated Admin & Moderator Management Center
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\Admin\AdminDashboardController::class, 'index'])->name('dashboard');

    // Browser push delivery settings, campaigns, subscription management, and delivery logs.
    Route::get('/push-notifications', [\App\Http\Controllers\Admin\AdminPushNotificationController::class, 'index'])->name('push-notifications.index');
    Route::post('/push-notifications/settings', [\App\Http\Controllers\Admin\AdminPushNotificationController::class, 'updateSettings'])->name('push-notifications.settings');
    Route::post('/push-notifications/generate-keys', [\App\Http\Controllers\Admin\AdminPushNotificationController::class, 'generateVapidKeys'])->name('push-notifications.generate-keys');
    Route::post('/push-notifications/campaigns', [\App\Http\Controllers\Admin\AdminPushNotificationController::class, 'storeCampaign'])
        ->middleware('throttle:5,1')
        ->name('push-notifications.campaigns.store');
    Route::get('/push-notifications/campaigns/{id}', [\App\Http\Controllers\Admin\AdminPushNotificationController::class, 'showCampaign'])->name('push-notifications.campaigns.show');
    Route::post('/push-notifications/campaigns/{id}/cancel', [\App\Http\Controllers\Admin\AdminPushNotificationController::class, 'cancelCampaign'])->name('push-notifications.campaigns.cancel');
    Route::delete('/push-notifications/subscriptions/{id}', [\App\Http\Controllers\Admin\AdminPushNotificationController::class, 'deleteSubscription'])->name('push-notifications.subscriptions.destroy');

    // Support Ticket Helpdesk
    Route::get('/tickets', [\App\Http\Controllers\Admin\AdminSupportTicketController::class, 'index'])->name('tickets.index');
    Route::post('/tickets/{id}/reply', [\App\Http\Controllers\Admin\AdminSupportTicketController::class, 'reply'])->name('tickets.reply');

    // Agency Service Orders & Client Live Chat Management
    Route::get('/service-orders', [\App\Http\Controllers\Admin\AdminServiceOrderController::class, 'index'])->name('service-orders.index');
    Route::get('/service-orders/{id}', [\App\Http\Controllers\Admin\AdminServiceOrderController::class, 'show'])->name('service-orders.show');
    Route::post('/service-orders/{id}/update', [\App\Http\Controllers\Admin\AdminServiceOrderController::class, 'updateStatus'])->name('service-orders.update');
    Route::post('/service-orders/{id}/reply', [\App\Http\Controllers\Admin\AdminServiceOrderController::class, 'reply'])->name('service-orders.reply');

    // Full Website Content & CMS Management Center
    Route::get('/content', [\App\Http\Controllers\Admin\AdminContentController::class, 'index'])->name('content.index');
    Route::post('/content', [\App\Http\Controllers\Admin\AdminContentController::class, 'update'])->name('content.update');
    Route::post('/content/toggle-section', [\App\Http\Controllers\Admin\AdminContentController::class, 'toggleSection'])->name('content.toggle-section');
    Route::post('/content/visual-save', [\App\Http\Controllers\Admin\AdminContentController::class, 'visualSave'])->name('content.visual-save');
    Route::post('/content/upload-media', [\App\Http\Controllers\Admin\AdminContentController::class, 'uploadMedia'])->name('content.upload-media');

    // Interactive Campus Map & Location Studio (গুগল ম্যাপ ও ক্যাম্পাস লোকেশন কন্ট্রোল)
    Route::get('/map-location', [\App\Http\Controllers\Admin\AdminMapController::class, 'index'])->name('map.index');
    Route::post('/map-location', [\App\Http\Controllers\Admin\AdminMapController::class, 'update'])->name('map.update');
    Route::post('/map-location/parse', [\App\Http\Controllers\Admin\AdminMapController::class, 'parsePreview'])->name('map.parse');

    // Customer & Social Reviews Management (Google, Facebook, Trustpilot)
    Route::get('/reviews', [\App\Http\Controllers\Admin\AdminReviewController::class, 'index'])->name('reviews.index');
    Route::post('/reviews', [\App\Http\Controllers\Admin\AdminReviewController::class, 'store'])->name('reviews.store');
    Route::put('/reviews/{id}', [\App\Http\Controllers\Admin\AdminReviewController::class, 'update'])->name('reviews.update');
    Route::post('/reviews/{id}/toggle', [\App\Http\Controllers\Admin\AdminReviewController::class, 'toggle'])->name('reviews.toggle');
    Route::delete('/reviews/{id}', [\App\Http\Controllers\Admin\AdminReviewController::class, 'destroy'])->name('reviews.destroy');
    Route::post('/reviews/settings', [\App\Http\Controllers\Admin\AdminReviewController::class, 'updateSettings'])->name('reviews.settings');

    // Agency Dynamic Services Catalog Management (সার্ভিস তৈরি, এডিট ও ডিলিট)
    Route::get('/agency-services', [\App\Http\Controllers\Admin\AdminAgencyServiceController::class, 'index'])->name('agency-services.index');
    Route::get('/agency-services/{id}', [\App\Http\Controllers\Admin\AdminAgencyServiceController::class, 'show'])->name('agency-services.show');
    Route::post('/agency-services', [\App\Http\Controllers\Admin\AdminAgencyServiceController::class, 'store'])->name('agency-services.store');
    Route::put('/agency-services/{id}', [\App\Http\Controllers\Admin\AdminAgencyServiceController::class, 'update'])->name('agency-services.update');
    Route::post('/agency-services/{id}/toggle', [\App\Http\Controllers\Admin\AdminAgencyServiceController::class, 'toggle'])->name('agency-services.toggle');
    Route::delete('/agency-services/{id}', [\App\Http\Controllers\Admin\AdminAgencyServiceController::class, 'destroy'])->name('agency-services.destroy');

    // Training Page Customization & Management (ট্রেনিং পেজ মডিফিকেশন ও কন্টেন্ট কাস্টমাইজেশন)
    Route::get('/training-page', [\App\Http\Controllers\Admin\AdminTrainingPageController::class, 'index'])->name('training-page.index');
    Route::post('/training-page', [\App\Http\Controllers\Admin\AdminTrainingPageController::class, 'update'])->name('training-page.update');
    Route::post('/training-page/reset', [\App\Http\Controllers\Admin\AdminTrainingPageController::class, 'resetDefaults'])->name('training-page.reset');

    // Activity, Security & Live Visitor Logs (লাইভ ভিজিটর মনিটর ও অডিট লগ)
    Route::get('/logs', [\App\Http\Controllers\Admin\AdminLogController::class, 'index'])->name('logs.index');
    Route::get('/logs/export', [\App\Http\Controllers\Admin\AdminLogController::class, 'exportCsv'])->name('logs.export');
    Route::post('/logs/prune', [\App\Http\Controllers\Admin\AdminLogController::class, 'prune'])->name('logs.prune');

    // Homepage Promotional Banners & Showcase Management (প্রমোশনাল ব্যানার ও স্লাইডার)
    Route::get('/promotional-banners', [\App\Http\Controllers\Admin\AdminPromotionalBannerController::class, 'index'])->name('promotional-banners.index');
    Route::post('/promotional-banners', [\App\Http\Controllers\Admin\AdminPromotionalBannerController::class, 'store'])->name('promotional-banners.store');
    Route::put('/promotional-banners/{id}', [\App\Http\Controllers\Admin\AdminPromotionalBannerController::class, 'update'])->name('promotional-banners.update');
    Route::post('/promotional-banners/{id}/toggle', [\App\Http\Controllers\Admin\AdminPromotionalBannerController::class, 'toggleStatus'])->name('promotional-banners.toggle');
    Route::post('/promotional-banners/toggle-section', [\App\Http\Controllers\Admin\AdminPromotionalBannerController::class, 'toggleSection'])->name('promotional-banners.toggle-section');
    Route::delete('/promotional-banners/{id}', [\App\Http\Controllers\Admin\AdminPromotionalBannerController::class, 'destroy'])->name('promotional-banners.destroy');

    // Tracking & Analytics Management (GA4, GTM, Google Search Console, Meta Pixel)
    Route::get('/analytics', [\App\Http\Controllers\Admin\AdminAnalyticsController::class, 'index'])->name('analytics.index');
    Route::post('/analytics', [\App\Http\Controllers\Admin\AdminAnalyticsController::class, 'update'])->name('analytics.update');
    Route::post('/analytics/test-connection', [\App\Http\Controllers\Admin\AdminAnalyticsController::class, 'testConnection'])->name('analytics.test-connection');
    Route::post('/analytics/audit', [\App\Http\Controllers\Admin\AdminAnalyticsController::class, 'audit'])->name('analytics.audit');

    // Course Management & Instructor Approvals
    Route::get('/courses', [\App\Http\Controllers\Admin\AdminCourseApprovalController::class, 'index'])->name('courses.index');
    Route::get('/courses/{id}/preview', [\App\Http\Controllers\Admin\AdminCourseApprovalController::class, 'preview'])->name('courses.preview');
    Route::post('/courses/{id}/approve', [\App\Http\Controllers\Admin\AdminCourseApprovalController::class, 'approve'])->name('courses.approve');
    Route::post('/courses/{id}/reject', [\App\Http\Controllers\Admin\AdminCourseApprovalController::class, 'reject'])->name('courses.reject');
    Route::post('/courses/{id}/toggle-featured', [\App\Http\Controllers\Admin\AdminCourseApprovalController::class, 'toggleFeatured'])->name('courses.toggle-featured');
    Route::post('/courses/{id}/students', [\App\Http\Controllers\Admin\AdminCourseApprovalController::class, 'updateStudents'])->name('courses.update-students');
    Route::delete('/courses/{id}', [\App\Http\Controllers\Admin\AdminCourseApprovalController::class, 'destroy'])->name('courses.destroy');

    // Teacher / Instructor Management & Access
    Route::get('/teachers', [\App\Http\Controllers\Admin\AdminTeacherController::class, 'index'])->name('teachers.index');
    Route::post('/teachers', [\App\Http\Controllers\Admin\AdminTeacherController::class, 'store'])->name('teachers.store');
    Route::post('/teachers/{id}/approve', [\App\Http\Controllers\Admin\AdminTeacherController::class, 'approve'])->name('teachers.approve');
    Route::post('/teachers/{id}/reject', [\App\Http\Controllers\Admin\AdminTeacherController::class, 'reject'])->name('teachers.reject');
    Route::post('/teachers/{id}/toggle-active', [\App\Http\Controllers\Admin\AdminTeacherController::class, 'toggleActive'])->name('teachers.toggle-active');
    Route::delete('/teachers/{id}', [\App\Http\Controllers\Admin\AdminTeacherController::class, 'destroy'])->name('teachers.destroy');

    // Manager / Staff Management & Access Control
    Route::get('/managers', [\App\Http\Controllers\Admin\AdminManagerController::class, 'index'])->name('managers.index');
    Route::post('/managers', [\App\Http\Controllers\Admin\AdminManagerController::class, 'store'])->name('managers.store');
    Route::post('/managers/{id}/toggle-active', [\App\Http\Controllers\Admin\AdminManagerController::class, 'toggleActive'])->name('managers.toggle-active');
    Route::delete('/managers/{id}', [\App\Http\Controllers\Admin\AdminManagerController::class, 'destroy'])->name('managers.destroy');

    // Student Management & Approvals
    Route::get('/students', [\App\Http\Controllers\Admin\AdminStudentController::class, 'index'])->name('students.index');
    Route::get('/students/create', [\App\Http\Controllers\Admin\AdminStudentController::class, 'create'])->name('students.create');
    Route::post('/students', [\App\Http\Controllers\Admin\AdminStudentController::class, 'store'])->name('students.store');
    Route::get('/students/{id}/login-as', [\App\Http\Controllers\Admin\AdminStudentController::class, 'loginAsStudent'])->name('students.login-as');
    Route::get('/students/{id}/nid-data', [\App\Http\Controllers\Admin\AdminStudentController::class, 'showNidData'])->name('students.nid-data');
    Route::get('/students/{id}/nid-document/{side}', [\App\Http\Controllers\Admin\AdminStudentController::class, 'viewNidDocument'])->name('students.nid-document');
    Route::post('/students/{id}/approve', [\App\Http\Controllers\Admin\AdminStudentController::class, 'approve'])->name('students.approve');
    Route::post('/students/{id}/toggle-active', [\App\Http\Controllers\Admin\AdminStudentController::class, 'toggleActive'])->name('students.toggle-active');
    Route::post('/students/{id}/password', [\App\Http\Controllers\Admin\AdminStudentController::class, 'updatePassword'])->name('students.password');
    Route::delete('/students/{id}', [\App\Http\Controllers\Admin\AdminStudentController::class, 'destroy'])->name('students.destroy');

    // Blog Posts Management
    Route::get('/blogs', [\App\Http\Controllers\Admin\AdminBlogController::class, 'index'])->name('blogs.index');
    Route::get('/blogs/create', [\App\Http\Controllers\Admin\AdminBlogController::class, 'create'])->name('blogs.create');
    Route::post('/blogs', [\App\Http\Controllers\Admin\AdminBlogController::class, 'store'])->name('blogs.store');
    Route::post('/blogs/categories', [\App\Http\Controllers\Admin\AdminBlogController::class, 'storeCategory'])->name('blogs.categories.store');
    Route::delete('/blogs/categories', [\App\Http\Controllers\Admin\AdminBlogController::class, 'destroyCategory'])->name('blogs.categories.destroy');
    Route::get('/blogs/{id}/edit', [\App\Http\Controllers\Admin\AdminBlogController::class, 'edit'])->name('blogs.edit');
    Route::put('/blogs/{id}', [\App\Http\Controllers\Admin\AdminBlogController::class, 'update'])->name('blogs.update');
    Route::delete('/blogs/{id}', [\App\Http\Controllers\Admin\AdminBlogController::class, 'destroy'])->name('blogs.destroy');
    Route::post('/blogs/{id}/toggle-publish', [\App\Http\Controllers\Admin\AdminBlogController::class, 'togglePublish'])->name('blogs.toggle-publish');

    // Course Enrollments & Admissions
    Route::get('/enrollments', [\App\Http\Controllers\Admin\AdminEnrollmentController::class, 'index'])->name('enrollments.index');
    Route::post('/enrollments/{id}/approve', [\App\Http\Controllers\Admin\AdminEnrollmentController::class, 'approve'])->name('enrollments.approve');
    Route::post('/enrollments/{id}/reject', [\App\Http\Controllers\Admin\AdminEnrollmentController::class, 'reject'])->name('enrollments.reject');
    Route::delete('/enrollments/{id}', [\App\Http\Controllers\Admin\AdminEnrollmentController::class, 'destroy'])->name('enrollments.destroy');

    // Task Submissions Review
    Route::get('/submissions', [\App\Http\Controllers\Admin\AdminJobSubmissionController::class, 'index'])->name('submissions.index');
    Route::get('/submissions/{id}/download', [\App\Http\Controllers\Admin\AdminJobSubmissionController::class, 'download'])->name('submissions.download');
    Route::post('/submissions/bulk-approve', [\App\Http\Controllers\Admin\AdminJobSubmissionController::class, 'bulkApprove'])->name('submissions.bulk-approve');
    Route::post('/submissions/{id}/approve', [\App\Http\Controllers\Admin\AdminJobSubmissionController::class, 'approve'])->name('submissions.approve');
    Route::post('/submissions/{id}/reject', [\App\Http\Controllers\Admin\AdminJobSubmissionController::class, 'reject'])->name('submissions.reject');
    Route::delete('/submissions/{id}', [\App\Http\Controllers\Admin\AdminJobSubmissionController::class, 'destroy'])->name('submissions.destroy');
    Route::get('/submissions-clean-cache', function () {
        \Illuminate\Support\Facades\Artisan::call('view:clear');
        \Illuminate\Support\Facades\Artisan::call('route:clear');
        \Illuminate\Support\Facades\Artisan::call('cache:clear');
        \App\Models\JobSubmission::whereNotIn('user_id', \App\Models\User::select('id'))->delete();
        if (function_exists('opcache_reset')) {
            @opcache_reset();
        }
        return redirect()->route('admin.submissions.index')->with('success', 'সার্ভার ভিউ ক্যাশ ও অচল সাবমিশন রেকর্ড সফলভাবে পরিষ্কার করা হয়েছে!');
    })->name('submissions.clean-cache');

    // Payout Requests Verification
    Route::get('/payouts', [\App\Http\Controllers\Admin\AdminPayoutController::class, 'index'])->name('payouts.index');
    Route::post('/payouts/{id}/approve', [\App\Http\Controllers\Admin\AdminPayoutController::class, 'approve'])->name('payouts.approve');
    Route::post('/payouts/{id}/reject', [\App\Http\Controllers\Admin\AdminPayoutController::class, 'reject'])->name('payouts.reject');
    Route::post('/payouts/settings', [\App\Http\Controllers\Admin\AdminPayoutController::class, 'updateSettings'])->name('payouts.settings');

    // Live Class Management & Dynamic Link Switching
    Route::get('/live-classes', [\App\Http\Controllers\Admin\AdminLiveClassController::class, 'index'])->name('live-classes.index');
    Route::post('/live-classes', [\App\Http\Controllers\Admin\AdminLiveClassController::class, 'store'])->name('live-classes.store');
    Route::post('/live-classes/{id}/link', [\App\Http\Controllers\Admin\AdminLiveClassController::class, 'updateLink'])->name('live-classes.update-link');
    Route::post('/live-classes/{id}/toggle-live', [\App\Http\Controllers\Admin\AdminLiveClassController::class, 'toggleLive'])->name('live-classes.toggle-live');
    Route::delete('/live-classes/{id}', [\App\Http\Controllers\Admin\AdminLiveClassController::class, 'destroy'])->name('live-classes.destroy');

    // Free Public Seminars & Workshops (ফ্রি সেমিনার ও ক্যারিয়ার ওয়ার্কশপ)
    Route::get('/seminars', [\App\Http\Controllers\Admin\AdminSeminarController::class, 'index'])->name('seminars.index');
    Route::post('/seminars', [\App\Http\Controllers\Admin\AdminSeminarController::class, 'store'])->name('seminars.store');
    Route::post('/seminars/settings', [\App\Http\Controllers\Admin\AdminSeminarController::class, 'updateSettings'])->name('seminars.settings');
    Route::put('/seminars/{id}', [\App\Http\Controllers\Admin\AdminSeminarController::class, 'update'])->name('seminars.update');
    Route::post('/seminars/{id}/update-link', [\App\Http\Controllers\Admin\AdminSeminarController::class, 'updateLink'])->name('seminars.update-link');
    Route::post('/seminars/{id}/toggle-live', [\App\Http\Controllers\Admin\AdminSeminarController::class, 'toggleLive'])->name('seminars.toggle-live');
    Route::post('/seminars/{id}/toggle-active', [\App\Http\Controllers\Admin\AdminSeminarController::class, 'toggleActive'])->name('seminars.toggle-active');
    Route::post('/seminars/{id}/toggle-featured', [\App\Http\Controllers\Admin\AdminSeminarController::class, 'toggleFeatured'])->name('seminars.toggle-featured');
    Route::post('/seminars/{id}/duplicate', [\App\Http\Controllers\Admin\AdminSeminarController::class, 'duplicate'])->name('seminars.duplicate');
    Route::delete('/seminars/{id}', [\App\Http\Controllers\Admin\AdminSeminarController::class, 'destroy'])->name('seminars.destroy');

    // Micro-Job Catalog Management
    Route::get('/micro-jobs', [\App\Http\Controllers\Admin\AdminMicroJobController::class, 'index'])->name('micro-jobs.index');
    Route::post('/micro-jobs', [\App\Http\Controllers\Admin\AdminMicroJobController::class, 'store'])->name('micro-jobs.store');
    Route::put('/micro-jobs/{id}', [\App\Http\Controllers\Admin\AdminMicroJobController::class, 'update'])->name('micro-jobs.update');
    Route::post('/micro-jobs/{id}/blog-reading-configuration', [\App\Http\Controllers\Admin\AdminMicroJobController::class, 'configureBlogReading'])->name('micro-jobs.blog-reading.configure');
    Route::post('/micro-jobs/{id}/toggle', [\App\Http\Controllers\Admin\AdminMicroJobController::class, 'toggle'])->name('micro-jobs.toggle');
    Route::delete('/micro-jobs/{id}', [\App\Http\Controllers\Admin\AdminMicroJobController::class, 'destroy'])->name('micro-jobs.destroy');
    Route::post('/micro-jobs/test-cloudinary', [\App\Http\Controllers\Admin\AdminMicroJobController::class, 'testCloudinary'])->name('micro-jobs.test-cloudinary');
    Route::post('/micro-jobs/test-s3', [\App\Http\Controllers\Admin\AdminMicroJobController::class, 'testCloudinary'])->name('micro-jobs.test-s3');

    // Cloudinary Cloud Storage Integration & Settings
    Route::get('/cloudinary', [\App\Http\Controllers\Admin\AdminCloudinaryController::class, 'index'])->name('cloudinary.index');
    Route::post('/cloudinary/save', [\App\Http\Controllers\Admin\AdminCloudinaryController::class, 'update'])->name('cloudinary.update');
    Route::post('/cloudinary/test', [\App\Http\Controllers\Admin\AdminCloudinaryController::class, 'testConnection'])->name('cloudinary.test');
    Route::post('/cloudinary/reset', [\App\Http\Controllers\Admin\AdminCloudinaryController::class, 'resetToEnv'])->name('cloudinary.reset');

    // Payment Gateway (UddoktaPay) Integration Management
    Route::get('/payments', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'index'])->name('payments.index');
    Route::post('/payments', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'update'])->name('payments.update');
    Route::post('/payments/test', [\App\Http\Controllers\Admin\AdminPaymentGatewayController::class, 'testConnection'])->name('payments.test');

    // Expense & Accounts Management (আয়-ব্যয় ও খরচ হিসাব)
    Route::get('/expenses', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'index'])->name('expenses.index');
    Route::post('/expenses', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'store'])->name('expenses.store');
    Route::put('/expenses/{id}', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'update'])->name('expenses.update');
    Route::delete('/expenses/{id}', [\App\Http\Controllers\Admin\AdminExpenseController::class, 'destroy'])->name('expenses.destroy');

    // SMTP & Email Settings Management (Brevo / Custom SMTP)
    Route::get('/mail', [\App\Http\Controllers\Admin\AdminMailController::class, 'index'])->name('mail.index');
    Route::post('/mail', [\App\Http\Controllers\Admin\AdminMailController::class, 'update'])->name('mail.update');
    Route::post('/mail/test', [\App\Http\Controllers\Admin\AdminMailController::class, 'sendTest'])->name('mail.test');
    Route::post('/mail/test-otp', [\App\Http\Controllers\Admin\AdminMailController::class, 'sendTestOtp'])->name('mail.test-otp');

    // WhatsApp Gateway Management (Kotha Sender API)
    Route::get('/whatsapp', [\App\Http\Controllers\Admin\AdminWhatsAppController::class, 'index'])->name('whatsapp.index');
    Route::post('/whatsapp', [\App\Http\Controllers\Admin\AdminWhatsAppController::class, 'update'])->name('whatsapp.update');
    Route::post('/whatsapp/test', [\App\Http\Controllers\Admin\AdminWhatsAppController::class, 'sendTest'])->name('whatsapp.test');

    // Invoices & Receipts Management (মানি রিসিট ও ইনভয়েস)
    Route::get('/invoices', [\App\Http\Controllers\Admin\AdminInvoiceController::class, 'index'])->name('invoices.index');
    Route::post('/invoices', [\App\Http\Controllers\Admin\AdminInvoiceController::class, 'store'])->name('invoices.store');
    Route::delete('/invoices/{id}', [\App\Http\Controllers\Admin\AdminInvoiceController::class, 'destroy'])->name('invoices.destroy');
    Route::post('/invoices/{id}/resend-email', [\App\Http\Controllers\Admin\AdminInvoiceController::class, 'resendEmail'])->name('invoices.resend-email');

    // Role Permissions & Role Management (রোল ও পারমিশন কন্ট্রোল)
    Route::get('/roles', [\App\Http\Controllers\Admin\AdminRoleController::class, 'index'])->name('roles.index');
    Route::post('/roles/permissions', [\App\Http\Controllers\Admin\AdminRoleController::class, 'updatePermissions'])->name('roles.update-permissions');
    Route::post('/roles/assign', [\App\Http\Controllers\Admin\AdminRoleController::class, 'assignUserRole'])->name('roles.assign');

    // Newsletter & Email Broadcast Center (নিউজলেটার ও ইমেইল ব্রডকাস্ট)
    Route::get('/newsletter', [\App\Http\Controllers\Admin\AdminNewsletterController::class, 'index'])->name('newsletter.index');
    Route::post('/newsletter/broadcast', [\App\Http\Controllers\Admin\AdminNewsletterController::class, 'sendBroadcast'])->name('newsletter.broadcast');
    Route::patch('/newsletter/subscribers/{id}/toggle', [\App\Http\Controllers\Admin\AdminNewsletterController::class, 'toggle'])->name('newsletter.toggle');
    Route::delete('/newsletter/subscribers/{id}', [\App\Http\Controllers\Admin\AdminNewsletterController::class, 'destroy'])->name('newsletter.destroy');
    Route::get('/newsletter/export', [\App\Http\Controllers\Admin\AdminNewsletterController::class, 'export'])->name('newsletter.export');

    // Database & Migration Manager (ডাটাবেজ কানেকশন ও ১-ক্লিক মাইগ্রেশন)
    Route::get('/database', [\App\Http\Controllers\Admin\AdminDatabaseController::class, 'index'])->name('database.index');
    Route::post('/database/test', [\App\Http\Controllers\Admin\AdminDatabaseController::class, 'testConnection'])->name('database.test');
    Route::post('/database/save', [\App\Http\Controllers\Admin\AdminDatabaseController::class, 'save'])->name('database.save');
    Route::post('/database/migrate', [\App\Http\Controllers\Admin\AdminDatabaseController::class, 'runMigration'])->name('database.migrate');
    Route::post('/database/import-sql', [\App\Http\Controllers\Admin\AdminDatabaseController::class, 'importSql'])->name('database.import-sql');

    // Affiliate Marketing & Client Leads Management (অ্যাফিলিয়েট ও প্রজেক্ট লিড)
    Route::get('/affiliates', [\App\Http\Controllers\Admin\AdminAffiliateController::class, 'index'])->name('affiliates.index');
    Route::post('/affiliates/leads/{id}', [\App\Http\Controllers\Admin\AdminAffiliateController::class, 'updateLead'])->name('affiliates.lead.update');
    Route::post('/affiliates/settings', [\App\Http\Controllers\Admin\AdminAffiliateController::class, 'updateSettings'])->name('affiliates.settings');
    Route::post('/affiliates/courses/{id}/commission', [\App\Http\Controllers\Admin\AdminAffiliateController::class, 'updateCourseCommission'])->name('affiliates.courses.commission');

    // Admin / Staff Profile & Avatar Update
    Route::post('/profile/update', [\App\Http\Controllers\Admin\AdminProfileController::class, 'update'])->name('profile.update');
});

// Google Search Console Dynamic HTML File Verification (e.g. /google1234567890abcdef.html)
Route::get('/google{code}.html', [\App\Http\Controllers\Admin\AdminAnalyticsController::class, 'verifyGoogleHtmlFile'])->where('code', '[a-zA-Z0-9_\-]+');

// Direct Storage Fallback Engine (Hardened against Directory Traversal & Information Leakage)
Route::get('/storage/{path}', function ($path) {
    // 1. Strict rejection of traversal vectors & null-bytes
    if (str_contains($path, '..') || str_contains($path, "\0") || str_contains($path, '\\')) {
        abort(404);
    }

    $cleanPath = ltrim(preg_replace('#^/?storage/#i', '', $path), '/');

    // 2. Block sensitive executable / system file extensions
    $ext = strtolower(pathinfo($cleanPath, PATHINFO_EXTENSION));
    $blockedExtensions = ['php', 'phtml', 'phar', 'env', 'sql', 'log', 'sqlite', 'sh', 'bat', 'htaccess', 'ini', 'conf', 'json', 'lock', 'git'];
    if (in_array($ext, $blockedExtensions, true) || str_starts_with(basename($cleanPath), '.')) {
        abort(404);
    }
    
    // 3. Check in storage/app/public/ with strict realpath containment
    $allowedPublicStorage = realpath(storage_path('app/public'));
    $filePath = storage_path('app/public/' . $cleanPath);
    $resolvedPath = realpath($filePath);
    if ($resolvedPath && $allowedPublicStorage && str_starts_with($resolvedPath, $allowedPublicStorage) && is_file($resolvedPath)) {
        if (request()->has('download') || in_array($ext, ['ai', 'psd', 'eps', 'zip', 'rar', '7z', 'cdr', 'fig', 'xd', 'tar', 'gz', 'bin'], true)) {
            return response()->download($resolvedPath, basename($resolvedPath), [
                'Content-Type' => 'application/octet-stream',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ]);
        }
        return response()->file($resolvedPath);
    }

    // 4. Check in public/uploads/ with strict realpath containment
    $allowedUploads = realpath(public_path('uploads'));
    $uploadsPath = public_path('uploads/' . $cleanPath);
    $resolvedUploads = realpath($uploadsPath);
    if ($resolvedUploads && $allowedUploads && str_starts_with($resolvedUploads, $allowedUploads) && is_file($resolvedUploads)) {
        if (request()->has('download') || in_array($ext, ['ai', 'psd', 'eps', 'zip', 'rar', '7z', 'cdr', 'fig', 'xd', 'tar', 'gz', 'bin'], true)) {
            return response()->download($resolvedUploads, basename($resolvedUploads), [
                'Content-Type' => 'application/octet-stream',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ]);
        }
        return response()->file($resolvedUploads);
    }

    // 5. Check directly in public/storage/ with strict realpath containment
    $allowedDirect = realpath(public_path('storage'));
    $directStorage = public_path('storage/' . $cleanPath);
    $resolvedDirect = realpath($directStorage);
    if ($resolvedDirect && $allowedDirect && str_starts_with($resolvedDirect, $allowedDirect) && is_file($resolvedDirect)) {
        if (request()->has('download') || in_array($ext, ['ai', 'psd', 'eps', 'zip', 'rar', '7z', 'cdr', 'fig', 'xd', 'tar', 'gz', 'bin'], true)) {
            return response()->download($resolvedDirect, basename($resolvedDirect), [
                'Content-Type' => 'application/octet-stream',
                'Cache-Control' => 'no-store, no-cache, must-revalidate',
            ]);
        }
        return response()->file($resolvedDirect);
    }

    abort(404);
})->where('path', '.*')->name('storage.fallback');
