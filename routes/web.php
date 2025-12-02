<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;

use App\Http\Controllers\Admin\HeadlineController;
use App\Http\Controllers\Admin\NavbarCategoryController;
use App\Http\Controllers\Admin\NavbarController;
use App\Http\Controllers\Admin\SliderController;
use App\Http\Controllers\Admin\TravelController;
use App\Http\Controllers\Admin\WorldNewsController;
use App\Http\Controllers\Admin\BreakingController;
use App\Http\Controllers\Admin\NationalNewsController;
use App\Http\Controllers\Admin\LatestNewsController;
use App\Http\Controllers\Admin\HomeGalleryController;
use App\Http\Controllers\Admin\WorldWide24Controller;
use App\Http\Controllers\Admin\ReThinkingController;
use App\Http\Controllers\Admin\SportNewsController;
use App\Http\Controllers\Admin\HealthNewsController;
use App\Http\Controllers\Admin\SchoolReportController;
use App\Http\Controllers\Admin\GrandSportsController;
use App\Http\Controllers\Admin\HealthToolController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\NewsController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/details/{slug}', [NewsController::class, 'details'])->name('details');
Route::get('/', [NewsController::class, 'index'])->name('home');

//public routes

Route::get('/world', [NewsController::class, 'world'])->name('world');

Route::get('/news', [NewsController::class, 'news'])->name('news');

Route::get('/sport', [NewsController::class, 'sport'])->name('sport');

Route::get('/health', [NewsController::class, 'health'])->name('health');

Route::get('/travel', [NewsController::class, 'travel'])->name('travel');

Route::get('/art', [NewsController::class, 'art'])->name('art');

Route::get('/tv-schedule', [NewsController::class, 'tv'])->name('tv');

Route::get('/more/{slug}', [NewsController::class, 'more'])->name('more');

Route::get('/pages', function () {
    return view('pages');
})->name('pages');

Route::get('/contact', function () {
    return view('contact');
})->name('contact');

Route::get('/currency-converter', [App\Http\Controllers\CurrencyController::class, 'index'])->name('currency');

Route::get('/mega-menu', function () {
    return view('mega');
})->name('mega');

// Ensure a generic 'login' route exists for packages / helpers that call route('login')
Route::get('/login', function () {
    return redirect()->route('admin.login');
})->name('login');





Route::prefix('admin')->group(function () {
    // Guest routes - login
    Route::middleware('guest')->group(function () {
        Route::get('/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
        Route::post('/login', [AuthController::class, 'login'])->name('admin.login.submit');
    });
    
    // Authenticated admin routes - only check 'auth', admin check is in controller/middleware
    Route::middleware('auth')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout'])->name('admin.logout');
        Route::get('/password', [AuthController::class, 'showChangePasswordForm'])->name('admin.password.change');
        Route::post('/password', [AuthController::class, 'changePassword'])->name('admin.password.update');
        Route::get('/dashboard', [DashboardController::class, 'dashboard'])->name('admin.dashboard');
    
        // navbar resources countroller routes
        Route::resource('/navbars', NavbarController::class);
        Route::resource('/navbar-subcategories', NavbarCategoryController::class);
        Route::resource('/sliders', SliderController::class);
        Route::resource('/breakings', BreakingController::class);
        Route::resource('/world-news', WorldNewsController::class);
        Route::resource('/national-news', NationalNewsController::class);
        Route::resource('/latest-news', LatestNewsController::class);
        Route::resource('/home-galleries', HomeGalleryController::class);
        Route::resource('/home-carousels', \App\Http\Controllers\Admin\HomeCarouselController::class);
        Route::resource('/world-wide24s', WorldWide24Controller::class);
        Route::resource('/re-thinking', ReThinkingController::class);
        Route::resource('/sport-news', SportNewsController::class);
        Route::resource('/health-news', HealthNewsController::class);
        Route::resource('/health-tools', HealthToolController::class);
        Route::resource('/school-reports', SchoolReportController::class);
        Route::resource('/grand-sports', GrandSportsController::class);
        Route::resource('/headlines', HeadlineController::class);
        Route::resource('/travel', TravelController::class);
        Route::resource('/art-entertaiments', \App\Http\Controllers\Admin\ArtEntertaimentController::class);
        Route::resource('/tv-schedules', \App\Http\Controllers\Admin\TvScheduleController::class);
        Route::resource('/extra-news', \App\Http\Controllers\Admin\ExtraNewsController::class);
        Route::get('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'index'])->name('admin.settings.index');
        Route::post('/settings', [App\Http\Controllers\Admin\SettingsController::class, 'update'])->name('admin.settings.update');

    });
});