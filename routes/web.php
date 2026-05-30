<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StationController;
use App\Http\Controllers\RailwayRouteController;
use App\Http\Controllers\TrainController;
use App\Http\Controllers\RakeController;
use App\Http\Controllers\ForecastingController;
use App\Http\Controllers\SchedulingController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/privacy', function () { return view('pages.privacy'); })->name('privacy');
Route::get('/terms', function () { return view('pages.terms'); })->name('terms');
Route::get('/support', function () { return view('pages.support'); })->name('support');
Route::get('/about', function () { return view('pages.about'); })->name('about');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/dashboard', function () {
        if (Auth::user()->isAdmin()) {
            return view('dashboard');
        }
        return view('user_dashboard');
    })->name('dashboard');

    // General Staff & Admin Routes
    Route::get('/tracking', function () {
        return view('tracking.index');
    })->name('tracking.index');

    Route::resource('stations', StationController::class);
    Route::resource('routes', RailwayRouteController::class);
    Route::resource('trains', TrainController::class);
    Route::resource('rakes', RakeController::class);
    Route::resource('maintenance', \App\Http\Controllers\MaintenanceController::class);
    Route::get('/scheduling', [SchedulingController::class, 'index'])->name('scheduling.index');
    Route::post('/scheduling', [SchedulingController::class, 'store'])->name('scheduling.store');
    Route::put('/scheduling/{schedule}', [SchedulingController::class, 'update'])->name('scheduling.update');
    Route::delete('/scheduling/{schedule}', [SchedulingController::class, 'destroy'])->name('scheduling.destroy');
    Route::get('/notifications', [\App\Http\Controllers\NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [\App\Http\Controllers\NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::get('/settings', [\App\Http\Controllers\SettingsController::class, 'index'])->name('settings.index');

    // Admin Only Routes
    Route::middleware('admin')->group(function () {
        Route::get('/forecasting', [ForecastingController::class, 'index'])->name('forecasting.index');
        Route::post('/forecasting/upload', [ForecastingController::class, 'upload'])->name('forecasting.upload');
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/excel', [ReportController::class, 'exportExcel'])->name('reports.excel');
        Route::get('/reports/pdf', [ReportController::class, 'exportPdf'])->name('reports.pdf');
        Route::get('/analytics', [\App\Http\Controllers\AnalyticsController::class, 'index'])->name('analytics.index');
        
        // Admin Users & Logs
        Route::resource('admin/users', \App\Http\Controllers\Admin\UserController::class, ['as' => 'admin']);
        Route::get('/admin/audit-logs', [\App\Http\Controllers\Admin\AuditLogController::class, 'index'])->name('admin.audit-logs');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
