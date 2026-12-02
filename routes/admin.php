<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AdController;
use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Admin\Auth\NewPasswordController;
use App\Http\Controllers\Admin\Auth\PasswordResetLinkController;
use App\Http\Controllers\Admin\BreakingController;
use App\Http\Controllers\Admin\CampaignController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\CommentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\EpaperController;
use App\Http\Controllers\Admin\GalleryController;
use App\Http\Controllers\Admin\HomepageController;
use App\Http\Controllers\Admin\MediaController;
use App\Http\Controllers\Admin\MenuController;
use App\Http\Controllers\Admin\MessageController;
use App\Http\Controllers\Admin\NewsletterController;
use App\Http\Controllers\Admin\NotFoundController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PollController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\RedirectController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\SeoController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\SubscriberController;
use App\Http\Controllers\Admin\TagController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\VideoController;
use App\Http\Controllers\Admin\WidgetController;
use Illuminate\Support\Facades\Route;

Route::redirect('/admin', '/admin/dashboard');

// Guest
Route::middleware('guest:admin')->prefix('admin')->as('admin.')->group(function () {
    Route::get('login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('login', [AuthenticatedSessionController::class, 'store']);

    Route::get('forgot-password', [PasswordResetLinkController::class, 'create'])->name('password.request');
    Route::post('forgot-password', [PasswordResetLinkController::class, 'store'])->middleware('throttle:6,1')->name('password.email');

    Route::get('reset-password/{token}', [NewPasswordController::class, 'create'])->name('password.reset');
    Route::post('reset-password', [NewPasswordController::class, 'store'])->name('password.store');
});

// Logged in admin
Route::middleware('auth:admin')->prefix('admin')->as('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'Index'])->name('dashboard');

    // Post
    Route::controller(PostController::class)->prefix('post')->as('post.')->group(function () {
        Route::get('/list', 'PostList')->name('list');
        Route::get('/add', 'PostAdd')->name('add');
        Route::get('/edit', 'PostEdit')->name('edit');
    });

    // Category
    Route::controller(CategoryController::class)->prefix('category')->as('category.')->group(function () {
        Route::get('/list', 'CategoryList')->name('list');
        Route::get('/add', 'CategoryAdd')->name('add');
        Route::get('/edit', 'CategoryEdit')->name('edit');
    });

    // Tag
    Route::controller(TagController::class)->prefix('tag')->as('tag.')->group(function () {
        Route::get('/list', 'TagList')->name('list');
        Route::get('/add', 'TagAdd')->name('add');
        Route::get('/edit', 'TagEdit')->name('edit');
    });

    // Breaking
    Route::controller(BreakingController::class)->prefix('breaking')->as('breaking.')->group(function () {
        Route::get('/list', 'BreakingList')->name('list');
        Route::get('/add', 'BreakingAdd')->name('add');
        Route::get('/edit', 'BreakingEdit')->name('edit');
    });

    // Page
    Route::controller(PageController::class)->prefix('page')->as('page.')->group(function () {
        Route::get('/list', 'PageList')->name('list');
        Route::get('/add', 'PageAdd')->name('add');
        Route::get('/edit', 'PageEdit')->name('edit');
    });

    // Comment
    Route::controller(CommentController::class)->prefix('comment')->as('comment.')->group(function () {
        Route::get('/list', 'CommentList')->name('list');
        Route::get('/edit', 'CommentEdit')->name('edit');
    });

    // Media
    Route::controller(MediaController::class)->prefix('media')->as('media.')->group(function () {
        Route::get('/list', 'MediaList')->name('list');
        Route::get('/add', 'MediaAdd')->name('add');
        Route::get('/edit', 'MediaEdit')->name('edit');
    });

    // Video
    Route::controller(VideoController::class)->prefix('video')->as('video.')->group(function () {
        Route::get('/list', 'VideoList')->name('list');
        Route::get('/add', 'VideoAdd')->name('add');
        Route::get('/edit', 'VideoEdit')->name('edit');
    });

    // Gallery
    Route::controller(GalleryController::class)->prefix('gallery')->as('gallery.')->group(function () {
        Route::get('/list', 'GalleryList')->name('list');
        Route::get('/add', 'GalleryAdd')->name('add');
        Route::get('/edit', 'GalleryEdit')->name('edit');
    });

    // Epaper
    Route::controller(EpaperController::class)->prefix('epaper')->as('epaper.')->group(function () {
        Route::get('/list', 'EpaperList')->name('list');
        Route::get('/add', 'EpaperAdd')->name('add');
        Route::get('/edit', 'EpaperEdit')->name('edit');
    });

    // Menu
    Route::controller(MenuController::class)->prefix('menu')->as('menu.')->group(function () {
        Route::get('/list', 'MenuList')->name('list');
        Route::get('/add', 'MenuAdd')->name('add');
        Route::get('/edit', 'MenuEdit')->name('edit');
    });

    // Poll
    Route::controller(PollController::class)->prefix('poll')->as('poll.')->group(function () {
        Route::get('/list', 'PollList')->name('list');
        Route::get('/add', 'PollAdd')->name('add');
        Route::get('/edit', 'PollEdit')->name('edit');
    });

    // Ad
    Route::controller(AdController::class)->prefix('ad')->as('ad.')->group(function () {
        Route::get('/list', 'AdList')->name('list');
        Route::get('/add', 'AdAdd')->name('add');
        Route::get('/edit', 'AdEdit')->name('edit');
    });

    // Newsletter
    Route::controller(NewsletterController::class)->prefix('newsletter')->as('newsletter.')->group(function () {
        Route::get('/list', 'NewsletterList')->name('list');
    });

    // Subscriber
    Route::controller(SubscriberController::class)->prefix('subscriber')->as('subscriber.')->group(function () {
        Route::get('/add', 'SubscriberAdd')->name('add');
        Route::get('/edit', 'SubscriberEdit')->name('edit');
    });

    // Campaign
    Route::controller(CampaignController::class)->prefix('campaign')->as('campaign.')->group(function () {
        Route::get('/add', 'CampaignAdd')->name('add');
        Route::get('/edit', 'CampaignEdit')->name('edit');
    });

    // Message
    Route::controller(MessageController::class)->prefix('message')->as('message.')->group(function () {
        Route::get('/list', 'MessageList')->name('list');
        Route::get('/view', 'MessageView')->name('view');
    });

    // User
    Route::controller(UserController::class)->prefix('user')->as('user.')->group(function () {
        Route::get('/list', 'UserList')->name('list');
        Route::get('/add', 'UserAdd')->name('add');
        Route::get('/edit', 'UserEdit')->name('edit');
    });

    // Role
    Route::controller(RoleController::class)->prefix('role')->as('role.')->group(function () {
        Route::get('/list', 'RoleList')->name('list');
        Route::get('/add', 'RoleAdd')->name('add');
        Route::get('/edit', 'RoleEdit')->name('edit');
    });

    // Seo
    Route::controller(SeoController::class)->prefix('seo')->as('seo.')->group(function () {
        Route::get('/list', 'SeoList')->name('list');
    });

    // Redirect
    Route::controller(RedirectController::class)->prefix('redirect')->as('redirect.')->group(function () {
        Route::get('/add', 'RedirectAdd')->name('add');
        Route::get('/edit', 'RedirectEdit')->name('edit');
    });

    // Analytics
    Route::controller(AnalyticsController::class)->prefix('analytics')->as('analytics.')->group(function () {
        Route::get('/list', 'AnalyticsList')->name('list');
    });

    // Homepage
    Route::controller(HomepageController::class)->prefix('homepage')->as('homepage.')->group(function () {
        Route::get('/list', 'HomepageList')->name('list');
    });

    // Widget
    Route::controller(WidgetController::class)->prefix('widget')->as('widget.')->group(function () {
        Route::get('/list', 'WidgetList')->name('list');
    });

    // Setting
    Route::controller(SettingController::class)->prefix('setting')->as('setting.')->group(function () {
        Route::get('/list', 'SettingList')->name('list');
    });

    // ActivityLog
    Route::controller(ActivityLogController::class)->prefix('activity-log')->as('activity.log.')->group(function () {
        Route::get('/list', 'ActivityLogList')->name('list');
    });

    // Profile
    Route::controller(ProfileController::class)->prefix('profile')->as('profile.')->group(function () {
        Route::get('/list', 'ProfileList')->name('list');
    });

    // NotFound
    Route::controller(NotFoundController::class)->prefix('not-found')->as('not.found.')->group(function () {
        Route::get('/list', 'NotFoundList')->name('list');
    });

    Route::post('logout', [AuthenticatedSessionController::class, 'destroy'])->name('logout');
});
