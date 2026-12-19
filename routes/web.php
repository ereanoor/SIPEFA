<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\ProfileController;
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

    Route::middleware('role:petugas')->group(function () {
        Route::patch('/reports/{report}/status', [ReportController::class, 'updateStatus'])
            ->name('reports.status.update');
        Route::patch('/reports/{report}/duplicate', [ReportController::class, 'markDuplicate'])
            ->name('reports.duplicate.mark');

        Route::resource('locations', LocationController::class)->except(['show']);
        Route::resource('users', UserController::class)->except(['show']);
    });
});

require __DIR__.'/auth.php';
