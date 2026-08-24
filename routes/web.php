<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PrintingController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\PrintingLeadController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Public Site (Phase 04/05/06)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Printing & Advertising (Phase 06)
Route::prefix('services/printing')->name('printing.')->group(function () {
    Route::get('/', [PrintingController::class, 'index'])->name('index');
    Route::get('/quote', [PrintingController::class, 'quote'])->name('quote');
    Route::post('/quote', [PrintingController::class, 'storeQuote'])->name('quote.store')->middleware('throttle:10,1');
    Route::get('/success', [PrintingController::class, 'success'])->name('quote.success');
});

// Route Stubs for Navigation completeness
// Computer Training (Phase 07)
Route::prefix('services/training')->name('training.')->group(function () {
    Route::get('/', [\App\Http\Controllers\TrainingController::class, 'index'])->name('index');
    Route::get('/register', [\App\Http\Controllers\TrainingController::class, 'register'])->name('register');
    Route::post('/register', [\App\Http\Controllers\TrainingController::class, 'storeRegistration'])->name('register.store')->middleware('throttle:10,1');
    Route::get('/success', [\App\Http\Controllers\TrainingController::class, 'success'])->name('register.success');
});

// Software Solutions (Phase 08)
Route::prefix('services/software')->name('software.')->group(function () {
    Route::get('/', [\App\Http\Controllers\SoftwareController::class, 'index'])->name('index');
    Route::get('/consultation', [\App\Http\Controllers\SoftwareController::class, 'consultation'])->name('consultation');
    Route::post('/consultation', [\App\Http\Controllers\SoftwareController::class, 'storeConsultation'])->name('consultation.store')->middleware('throttle:10,1');
    Route::get('/success', [\App\Http\Controllers\SoftwareController::class, 'success'])->name('consultation.success');
});

// Start a Project (Phase 09)
Route::prefix('start')->name('start.')->group(function () {
    Route::get('/', [\App\Http\Controllers\StartProjectController::class, 'index'])->name('index');
    Route::get('/general', [\App\Http\Controllers\StartProjectController::class, 'general'])->name('general');
    Route::post('/general', [\App\Http\Controllers\StartProjectController::class, 'storeGeneral'])->name('general.store')->middleware('throttle:10,1');
    Route::get('/general/success', [\App\Http\Controllers\StartProjectController::class, 'success'])->name('general.success');
});

Route::get('/portfolio', [\App\Http\Controllers\PageController::class, 'portfolio'])->name('portfolio');
Route::get('/about', [\App\Http\Controllers\PageController::class, 'about'])->name('about');

Route::get('/insights', [\App\Http\Controllers\PageController::class, 'insights'])->name('insights');
Route::get('/insights/{insight:slug}', [\App\Http\Controllers\PageController::class, 'showInsight'])->name('insights.show');

// Legal & Contact Redirect
Route::redirect('/contact', '/start');
Route::get('/privacy', [\App\Http\Controllers\PageController::class, 'privacy'])->name('privacy');
Route::get('/terms', [\App\Http\Controllers\PageController::class, 'terms'])->name('terms');

/*
|--------------------------------------------------------------------------
| Admin Panel Routes
|--------------------------------------------------------------------------
*/

Route::prefix('admin')->name('admin.')->group(function () {
    // Auth Routes
    Route::get('/login', [\App\Http\Controllers\Admin\AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [\App\Http\Controllers\Admin\AuthController::class, 'login'])->name('login.store')->middleware('throttle:5,1');
    Route::post('/logout', [\App\Http\Controllers\Admin\AuthController::class, 'logout'])->name('logout');

    // Protected Admin Routes
    Route::middleware(['auth'])->group(function () {
        Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
        
        // Printing Leads
        Route::prefix('leads/printing')->name('leads.printing.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\PrintingLeadController::class, 'index'])->name('index');
            Route::get('/{lead}', [\App\Http\Controllers\Admin\PrintingLeadController::class, 'show'])->name('show');
            Route::patch('/{lead}/status', [\App\Http\Controllers\Admin\PrintingLeadController::class, 'updateStatus'])->name('update-status');
        });

        // Training Leads
        Route::prefix('leads/training')->name('leads.training.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\TrainingLeadController::class, 'index'])->name('index');
            Route::get('/{lead}', [\App\Http\Controllers\Admin\TrainingLeadController::class, 'show'])->name('show');
            Route::patch('/{lead}/status', [\App\Http\Controllers\Admin\TrainingLeadController::class, 'updateStatus'])->name('status');
        });

        // Software Leads
        Route::prefix('leads/software')->name('leads.software.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\SoftwareLeadController::class, 'index'])->name('index');
            Route::get('/{lead}', [\App\Http\Controllers\Admin\SoftwareLeadController::class, 'show'])->name('show');
            Route::patch('/{lead}/status', [\App\Http\Controllers\Admin\SoftwareLeadController::class, 'updateStatus'])->name('status');
        });

        // General Leads
        Route::prefix('leads/general')->name('leads.general.')->group(function () {
            Route::get('/', [\App\Http\Controllers\Admin\GeneralLeadController::class, 'index'])->name('index');
            Route::get('/{lead}', [\App\Http\Controllers\Admin\GeneralLeadController::class, 'show'])->name('show');
            Route::patch('/{lead}/status', [\App\Http\Controllers\Admin\GeneralLeadController::class, 'updateStatus'])->name('status');
        });

        // Secure File Downloads
        Route::get('/download', [\App\Http\Controllers\Admin\FileDownloadController::class, 'download'])->name('download');

        // Content Modules
        Route::prefix('content')->name('content.')->group(function () {
            Route::resource('portfolio', \App\Http\Controllers\Admin\Content\PortfolioController::class);
            Route::resource('testimonials', \App\Http\Controllers\Admin\Content\TestimonialController::class);
            Route::resource('insights', \App\Http\Controllers\Admin\Content\InsightController::class);
        });

        // System Settings
        Route::prefix('system')->name('system.')->group(function () {
            Route::get('/settings', [\App\Http\Controllers\Admin\System\SettingController::class, 'index'])->name('settings.index');
        });
    });
});
