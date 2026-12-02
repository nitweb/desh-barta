<?php

use App\Http\Controllers\frontend\FrontendController;
use App\Http\Controllers\Frontend\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'Index'])->name('home');

Route::get('/about-us', [FrontendController::class, 'AboutUs'])->name('about.us');

Route::get('/contact-us', [FrontendController::class, 'ContactUs'])->name('contact.us');

Route::get('/advertise', [FrontendController::class, 'Advertise'])->name('advertise');

Route::get('/careers', [FrontendController::class, 'Careers'])->name('careers');

Route::get('/privacy-policy', [FrontendController::class, 'PrivacyPolicy'])->name('privacy.policy');

Route::get('/terms-of-use', [FrontendController::class, 'TermsOfUse'])->name('terms.of.use');

Route::get('/sitemap', [FrontendController::class, 'Sitemap'])->name('sitemap');

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/admin/dashboard', function () {
    return view('admin.dashboard.index');
})->middleware(['auth:admin', 'verified'])->name('admin.dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__ . '/auth.php';
