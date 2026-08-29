<?php

use App\Http\Controllers\Admin\BrandSettingController;
use App\Http\Controllers\Admin\CoupleController as AdminCoupleController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\GuestbookController as AdminGuestbookController;
use App\Http\Controllers\Admin\ImpersonationController;
use App\Http\Controllers\Admin\MusicTrackController as AdminMusicTrackController;
use App\Http\Controllers\Admin\PlanTierController as AdminPlanTierController;
use App\Http\Controllers\Admin\TemplateController as AdminTemplateController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Couple\BudgetPlannerController;
use App\Http\Controllers\Couple\DashboardController as CoupleDashboardController;
use App\Http\Controllers\Couple\EventController;
use App\Http\Controllers\Couple\GalleryController;
use App\Http\Controllers\Couple\GiftAccountController;
use App\Http\Controllers\Couple\GiftRegistryController;
use App\Http\Controllers\Couple\GuestbookController as CoupleGuestbookController;
use App\Http\Controllers\Couple\GuestController;
use App\Http\Controllers\Couple\InvitationSettingsController;
use App\Http\Controllers\Couple\LoveStoryController;
use App\Http\Controllers\Couple\OnboardingController;
use App\Http\Controllers\Couple\PhotoboothController;
use App\Http\Controllers\Couple\ReceptionController;
use App\Http\Controllers\Couple\SeatingTableController;
use App\Http\Controllers\Couple\ThemeController;
use App\Http\Controllers\Couple\UpgradeController;
use App\Http\Controllers\Couple\VideoController;
use App\Http\Controllers\Couple\VisualBuilderController;
use App\Http\Controllers\Couple\WeddingArchiveController;
use App\Http\Controllers\Couple\WhatsappBlasterController;
use App\Http\Controllers\Couple\WhatsappTemplateController;
use App\Http\Controllers\Guest\CalendarController;
use App\Http\Controllers\Guest\GiftRegistryClaimController;
use App\Http\Controllers\Guest\InvitationController;
use App\Http\Controllers\Guest\PhotoboothStudioController;
use App\Http\Controllers\Guest\ReceptionScannerController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\Payment\MayarWebhookController;
use App\Http\Controllers\Payment\MidtransWebhookController;
use App\Models\Couple;
use App\Models\PlanTier;
use App\Models\Template;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', function () {
    $templates = Template::where('is_active', true)->get();
    $tiers = PlanTier::where('is_active', true)->orderBy('sort_order')->get();
    if ($tiers->isEmpty()) {
        $tiers = collect(PlanTier::defaultDefinitions())->map(fn ($data) => new PlanTier($data));
    }
    $demoCouple = Couple::where('is_active', true)->first();

    return view('welcome', compact('templates', 'tiers', 'demoCouple'));
})->name('home');

// Mayar Payment Webhook / Notification Handler (Public POST)
Route::post('payments/mayar/webhook', [MayarWebhookController::class, 'handle'])
    ->name('payments.mayar.webhook');

// Midtrans Payment Webhook / Notification Handler (Public POST)
Route::post('payments/midtrans/notification', [MidtransWebhookController::class, 'handle'])
    ->name('payments.midtrans.notification');

// Public Legal & Company Information Pages (Required for Midtrans Approval)
Route::name('pages.')->group(function () {
    Route::get('terms', [PageController::class, 'terms'])->name('terms');
    Route::get('privacy', [PageController::class, 'privacy'])->name('privacy');
    Route::get('refund-policy', [PageController::class, 'refundPolicy'])->name('refund');
    Route::get('contact', [PageController::class, 'contact'])->name('contact');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (public)
|--------------------------------------------------------------------------
*/
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.attempt');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'sendOtp'])->name('register.send-otp')->middleware('throttle:10,1');
Route::get('/register/verify-otp', [RegisterController::class, 'showOtpForm'])->name('register.verify');
Route::post('/register/verify-otp', [RegisterController::class, 'verifyOtp'])->name('register.verify-otp')->middleware('throttle:15,1');
Route::post('/register/resend-otp', [RegisterController::class, 'resendOtp'])->name('register.resend-otp')->middleware('throttle:10,1');

// Password Reset Routes (public)
Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email')->middleware('throttle:10,1');
Route::get('/reset-password/{token}', [ForgotPasswordController::class, 'showResetForm'])->name('password.reset');
Route::post('/reset-password', [ForgotPasswordController::class, 'reset'])->name('password.update')->middleware('throttle:15,1');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Couple & Account Management
        Route::post('couples/{couple}/toggle-active', [AdminCoupleController::class, 'toggleActive'])->name('couples.toggle-active');
        Route::post('couples/{couple}/extend-subscription', [AdminCoupleController::class, 'extendSubscription'])->name('couples.extend-subscription');
        Route::post('couples/{couple}/impersonate', [ImpersonationController::class, 'impersonate'])->name('couples.impersonate');
        Route::resource('couples', AdminCoupleController::class);

        // Template & Theme Catalog
        Route::post('templates/{template}/toggle-active', [AdminTemplateController::class, 'toggleActive'])->name('templates.toggle-active');
        Route::get('templates/{template}/preview', [AdminTemplateController::class, 'preview'])->name('templates.preview');
        Route::resource('templates', AdminTemplateController::class);

        // Music Library Management
        Route::post('music-tracks/{music_track}/toggle-active', [AdminMusicTrackController::class, 'toggleActive'])->name('music-tracks.toggle-active');
        Route::resource('music-tracks', AdminMusicTrackController::class);

        // Global Guestbook Moderation
        Route::post('guestbook/{guestbook}/toggle-approval', [AdminGuestbookController::class, 'toggleApproval'])->name('guestbook.toggle-approval');
        Route::resource('guestbook', AdminGuestbookController::class)->only(['index', 'destroy']);

        // Dynamic Plan Tiers & Limits Management
        Route::resource('plan-tiers', AdminPlanTierController::class)->only(['index', 'update']);

        // Brand, Contact & Legal Settings
        Route::get('brand-settings', [BrandSettingController::class, 'edit'])->name('brand-settings.edit');
        Route::put('brand-settings', [BrandSettingController::class, 'update'])->name('brand-settings.update');
    });

// Impersonation leave route (accessible by couple auth if impersonator_id is in session)
Route::post('admin/impersonate/leave', [ImpersonationController::class, 'leave'])
    ->name('admin.impersonate.leave')
    ->middleware('auth');

/*
|--------------------------------------------------------------------------
| Calendar ICS Export Routes (public)
|--------------------------------------------------------------------------
*/
Route::prefix('{couple:slug}')->group(function () {
    Route::get('calendar.ics', [CalendarController::class, 'downloadAllIcs'])->name('calendar.all');
    Route::get('events/{event}/calendar.ics', [CalendarController::class, 'downloadEventIcs'])->name('calendar.event');
});

/*
|--------------------------------------------------------------------------
| Guest Invitation Routes (public — must be defined BEFORE couple dashboard)
|--------------------------------------------------------------------------
*/
Route::prefix('{couple:slug}/invite')
    ->name('invite.')
    ->group(function () {
        Route::get('/', [InvitationController::class, 'show'])->name('show');
    });

/*
|--------------------------------------------------------------------------
| On-Site Receptionist QR Scanner Routes (public with PIN auth)
|--------------------------------------------------------------------------
*/
Route::prefix('{couple:slug}/reception')
    ->name('reception.')
    ->group(function () {
        Route::get('login', [ReceptionScannerController::class, 'showAuth'])->name('auth');
        Route::post('login', [ReceptionScannerController::class, 'verifyPin'])->name('verify-pin');
        Route::get('scanner', [ReceptionScannerController::class, 'showScanner'])->name('scanner');
        Route::post('checkin', [ReceptionScannerController::class, 'processCheckin'])->name('checkin.process');
        Route::get('search', [ReceptionScannerController::class, 'manualSearch'])->name('search');
        Route::post('logout', [ReceptionScannerController::class, 'logout'])->name('logout');
    });

/*
|--------------------------------------------------------------------------
| Guest Virtual Photobooth Studio Routes (public)
|--------------------------------------------------------------------------
*/
Route::prefix('{couple:slug}/studio')
    ->name('photobooth.')
    ->group(function () {
        Route::get('/', [PhotoboothStudioController::class, 'showStudio'])->name('studio');
        Route::post('upload', [PhotoboothStudioController::class, 'submitPhoto'])->name('submit');
    });

/*
|--------------------------------------------------------------------------
| Couple Dashboard Routes (auth-protected)
|--------------------------------------------------------------------------
*/
Route::prefix('{couple:slug}')
    ->name('couple.')
    ->middleware(['auth', 'role:couple', 'couple.owner'])
    ->group(function () {
        // Onboarding Wizard (for new couples)
        Route::get('onboarding', [OnboardingController::class, 'show'])->name('onboarding');
        Route::post('onboarding', [OnboardingController::class, 'save'])->name('onboarding.save');
        Route::post('onboarding/skip', [OnboardingController::class, 'skip'])->name('onboarding.skip');

        // Dashboard overview
        Route::get('/', [CoupleDashboardController::class, 'index'])->name('dashboard');

        // Subscription Upgrade, Mayar Headless Checkout, Coupons & Plans
        Route::get('upgrade', [UpgradeController::class, 'show'])->name('upgrade.show');
        Route::post('upgrade', [UpgradeController::class, 'upgrade'])->name('upgrade.process');
        Route::post('upgrade/coupon/validate', [UpgradeController::class, 'validateCoupon'])->name('upgrade.coupon.validate');
        Route::post('upgrade/checkout', [UpgradeController::class, 'checkout'])->name('upgrade.checkout');
        Route::get('upgrade/orders/{order}', [UpgradeController::class, 'showOrder'])->name('upgrade.order');
        Route::post('upgrade/orders/{order}/sync', [UpgradeController::class, 'syncOrder'])->name('upgrade.order.sync');
        Route::post('upgrade/orders/{order}/change-payment-method', [UpgradeController::class, 'changePaymentMethod'])->name('upgrade.order.change-payment-method');
        Route::post('upgrade/orders/{order}/cancel', [UpgradeController::class, 'cancelOrder'])->name('upgrade.order.cancel');

        // Theme / Template Selection
        Route::get('theme', [ThemeController::class, 'edit'])->name('theme.edit');
        Route::put('theme', [ThemeController::class, 'update'])->name('theme.update');

        // Visual Builder (Live WYSIWYG In-Place Editor)
        Route::get('builder', [VisualBuilderController::class, 'index'])->name('builder.index');
        Route::get('builder/preview', [VisualBuilderController::class, 'preview'])->name('builder.preview');
        Route::post('builder/update-field', [VisualBuilderController::class, 'updateField'])->name('builder.update-field');
        Route::post('builder/upload-photo', [VisualBuilderController::class, 'uploadPhoto'])->name('builder.upload-photo');
        Route::post('builder/remove-photo', [VisualBuilderController::class, 'removePhoto'])->name('builder.remove-photo');
        Route::post('builder/toggle-section', [VisualBuilderController::class, 'toggleSection'])->name('builder.toggle-section');
        Route::post('builder/update-theme', [VisualBuilderController::class, 'updateTheme'])->name('builder.update-theme');
        Route::post('builder/reorder-sections', [VisualBuilderController::class, 'reorderSections'])->name('builder.reorder-sections');

        // Events (ceremony / reception schedule)
        Route::resource('events', EventController::class)
            ->except(['show']);

        // Gallery (photo uploads)
        Route::get('gallery', [GalleryController::class, 'index'])->name('gallery.index');
        Route::post('gallery', [GalleryController::class, 'store'])->name('gallery.store');
        Route::delete('gallery/{galleryPhoto}', [GalleryController::class, 'destroy'])->name('gallery.destroy');

        // Video Embed (YouTube / Vimeo links)
        Route::get('videos', [VideoController::class, 'index'])->name('videos.index');
        Route::post('videos', [VideoController::class, 'store'])->name('videos.store');
        Route::put('videos/{video}', [VideoController::class, 'update'])->name('videos.update');
        Route::delete('videos/{video}', [VideoController::class, 'destroy'])->name('videos.destroy');
        Route::post('videos/reorder', [VideoController::class, 'reorder'])->name('videos.reorder');

        // Gift / bank accounts
        Route::resource('gift-accounts', GiftAccountController::class)
            ->except(['show']);

        // Guests management & bulk import
        Route::get('guests/template', [GuestController::class, 'downloadTemplate'])->name('guests.template');
        Route::get('guests/import', [GuestController::class, 'importForm'])->name('guests.import');
        Route::post('guests/import', [GuestController::class, 'import'])->name('guests.import.process');
        Route::get('guests/export', [GuestController::class, 'export'])->name('guests.export');
        Route::resource('guests', GuestController::class)->except(['show']);

        // Doa & Ucapan Tamu (Guestbook Wishes Moderation)
        Route::get('guestbook', [CoupleGuestbookController::class, 'index'])->name('guestbook.index');
        Route::post('guestbook/{guestbookMessage}/toggle-approval', [CoupleGuestbookController::class, 'toggleApproval'])->name('guestbook.toggle-approval');
        Route::delete('guestbook/{guestbookMessage}', [CoupleGuestbookController::class, 'destroy'])->name('guestbook.destroy');

        // Reception & Digital Guestbook Dashboard (Live Day-of Attendance)
        Route::get('reception', [ReceptionController::class, 'index'])->name('reception.index');
        Route::put('reception/settings', [ReceptionController::class, 'updateSettings'])->name('reception.settings.update');
        Route::get('reception/export', [ReceptionController::class, 'export'])->name('reception.export');

        // Seating Chart & Table Allocation Planner
        Route::get('seating', [SeatingTableController::class, 'index'])->name('seating.index');
        Route::post('seating/tables', [SeatingTableController::class, 'store'])->name('seating.store');
        Route::put('seating/tables/{seatingTable}', [SeatingTableController::class, 'update'])->name('seating.update');
        Route::delete('seating/tables/{seatingTable}', [SeatingTableController::class, 'destroy'])->name('seating.destroy');
        Route::post('seating/tables/{seatingTable}/assign-guests', [SeatingTableController::class, 'assignGuests'])->name('seating.assign-guests');
        Route::delete('seating/guests/{guest}/unassign', [SeatingTableController::class, 'unassignGuest'])->name('seating.unassign');
        Route::get('seating/export', [SeatingTableController::class, 'exportCsv'])->name('seating.export-csv');

        // Wedding Wishlist & Gift Registry
        Route::get('wishlist', [GiftRegistryController::class, 'index'])->name('wishlist.index');
        Route::post('wishlist', [GiftRegistryController::class, 'store'])->name('wishlist.store');
        Route::put('wishlist/{giftRegistry}', [GiftRegistryController::class, 'update'])->name('wishlist.update');
        Route::patch('wishlist/{giftRegistry}/toggle-claim', [GiftRegistryController::class, 'toggleClaim'])->name('wishlist.toggle-claim');
        Route::delete('wishlist/{giftRegistry}', [GiftRegistryController::class, 'destroy'])->name('wishlist.destroy');

        // Smart Wedding Budget & Expense Planner
        Route::get('budget', [BudgetPlannerController::class, 'index'])->name('budget.index');
        Route::post('budget/categories', [BudgetPlannerController::class, 'storeCategory'])->name('budget.categories.store');
        Route::put('budget/categories/{budgetCategory}', [BudgetPlannerController::class, 'updateCategory'])->name('budget.categories.update');
        Route::delete('budget/categories/{budgetCategory}', [BudgetPlannerController::class, 'destroyCategory'])->name('budget.categories.destroy');
        Route::post('budget/expenses', [BudgetPlannerController::class, 'storeExpense'])->name('budget.expenses.store');
        Route::put('budget/expenses/{budgetExpense}', [BudgetPlannerController::class, 'updateExpense'])->name('budget.expenses.update');
        Route::delete('budget/expenses/{budgetExpense}', [BudgetPlannerController::class, 'destroyExpense'])->name('budget.expenses.destroy');
        Route::get('budget/export', [BudgetPlannerController::class, 'exportCsv'])->name('budget.export-csv');

        // Virtual Photobooth & Twibbon Studio Management
        Route::get('photobooth', [PhotoboothController::class, 'index'])->name('photobooth.index');
        Route::post('photobooth/frames', [PhotoboothController::class, 'storeFrame'])->name('photobooth.frames.store');
        Route::patch('photobooth/frames/{frame}/toggle', [PhotoboothController::class, 'toggleFrame'])->name('photobooth.frames.toggle');
        Route::delete('photobooth/frames/{frame}', [PhotoboothController::class, 'destroyFrame'])->name('photobooth.frames.destroy');
        Route::patch('photobooth/photos/{photo}/approval', [PhotoboothController::class, 'toggleApproval'])->name('photobooth.photos.toggle');
        Route::delete('photobooth/photos/{photo}', [PhotoboothController::class, 'destroyPhoto'])->name('photobooth.photos.destroy');
        Route::get('photobooth/export-zip', [WeddingArchiveController::class, 'downloadPhotoboothZip'])->name('photobooth.export-zip');

        // Wedding Memory Archive & Bulk Album ZIP Downloads
        Route::get('archive/photobooth-zip', [WeddingArchiveController::class, 'downloadPhotoboothZip'])->name('archive.photobooth-zip');
        Route::get('archive/gallery-zip', [WeddingArchiveController::class, 'downloadGalleryZip'])->name('archive.gallery-zip');
        Route::get('archive/master-vault', [WeddingArchiveController::class, 'downloadMasterVaultZip'])->name('archive.master-vault');

        // Invitation Content, Love Story & Modular Section Settings
        Route::get('invitation-settings', [InvitationSettingsController::class, 'edit'])->name('invitation-settings.edit');
        Route::put('invitation-settings', [InvitationSettingsController::class, 'update'])->name('invitation-settings.update');

        // Interactive Love Story & Milestones Timeline
        Route::get('love-story', [LoveStoryController::class, 'index'])->name('love-story.index');
        Route::post('love-story', [LoveStoryController::class, 'store'])->name('love-story.store');
        Route::put('love-story/narrative', [LoveStoryController::class, 'updateNarrative'])->name('love-story.narrative.update');
        Route::post('love-story/switch-mode', [LoveStoryController::class, 'switchMode'])->name('love-story.switch-mode');
        Route::put('love-story/{loveStory}', [LoveStoryController::class, 'update'])->name('love-story.update');
        Route::delete('love-story/{loveStory}', [LoveStoryController::class, 'destroy'])->name('love-story.destroy');
        Route::post('love-story/reorder', [LoveStoryController::class, 'reorder'])->name('love-story.reorder');

        // WhatsApp Broadcast Blaster & WAHA Automated Gateway
        Route::get('whatsapp-blaster', [WhatsappBlasterController::class, 'index'])->name('whatsapp-blaster.index');
        Route::post('whatsapp-blaster/waha/start', [WhatsappBlasterController::class, 'wahaStart'])->name('whatsapp-blaster.waha.start');
        Route::get('whatsapp-blaster/waha/status', [WhatsappBlasterController::class, 'wahaStatus'])->name('whatsapp-blaster.waha.status');
        Route::post('whatsapp-blaster/waha/logout', [WhatsappBlasterController::class, 'wahaLogout'])->name('whatsapp-blaster.waha.logout');
        Route::post('whatsapp-blaster/waha/send/{guest}', [WhatsappBlasterController::class, 'wahaSendSingle'])->name('whatsapp-blaster.waha.send');
        Route::post('whatsapp-blaster/guests/{guest}/sent', [WhatsappBlasterController::class, 'markSent'])->name('whatsapp-blaster.mark-sent');
        Route::post('whatsapp-blaster/guests/{guest}/unsent', [WhatsappBlasterController::class, 'markUnsent'])->name('whatsapp-blaster.mark-unsent');
        Route::post('whatsapp-blaster/bulk-action', [WhatsappBlasterController::class, 'bulkAction'])->name('whatsapp-blaster.bulk-action');
        Route::get('whatsapp-template', [WhatsappTemplateController::class, 'edit'])->name('whatsapp.edit');
        Route::put('whatsapp-template', [WhatsappTemplateController::class, 'update'])->name('whatsapp.update');
        Route::post('whatsapp-template/reset', [WhatsappTemplateController::class, 'reset'])->name('whatsapp.reset');
    });

/*
|--------------------------------------------------------------------------
| Guest Wishlist & Gift Registry Claim Routes (public)
|--------------------------------------------------------------------------
*/
Route::prefix('{couple:slug}/wishlist')
    ->name('wishlist.')
    ->group(function () {
        Route::post('{giftRegistry}/claim', [GiftRegistryClaimController::class, 'claim'])->name('claim');
        Route::post('{giftRegistry}/chip-in', [GiftRegistryClaimController::class, 'chipIn'])->name('chip-in');
    });
