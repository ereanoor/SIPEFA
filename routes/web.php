<?php

use App\Http\Controllers\ContactPetugasController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RecapitulationController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', DashboardController::class)
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/reports/check-duplicates', [ReportController::class, 'checkDuplicates'])
        ->name('reports.check-duplicates');

    Route::resource('reports', ReportController::class);

    Route::get('/hubungi-petugas', [ContactPetugasController::class, 'create'])
        ->name('contact-petugas.create');
    Route::post('/hubungi-petugas', [ContactPetugasController::class, 'store'])
        ->name('contact-petugas.store');

    Route::middleware('role:petugas')->group(function () {
        Route::patch('/reports/{report}/status', [ReportController::class, 'updateStatus'])
            ->name('reports.status.update');
        Route::patch('/reports/{report}/duplicate', [ReportController::class, 'markDuplicate'])
            ->name('reports.duplicate.mark');

        Route::resource('locations', LocationController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);

        Route::get('/recapitulation', [RecapitulationController::class, 'index'])
            ->name('recapitulation.index');
        Route::get('/recapitulation/export', [RecapitulationController::class, 'export'])
            ->name('recapitulation.export');

        Route::get('/notifications', [NotificationController::class, 'index'])
            ->name('notifications.index');
        Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])
            ->name('notifications.unread-count');
        Route::patch('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])
            ->name('notifications.read-all');
        Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])
            ->name('notifications.read');
    });
});

require __DIR__.'/auth.php';
