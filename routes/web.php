<?php

use App\Http\Controllers\Admin\LeadController as AdminLeadController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\SolarController;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;

// Public Website Routes
Route::get('/', [SolarController::class, 'index'])->name('home');
Route::post('/calculate', [SolarController::class, 'calculate'])->name('solar.calculate');
Route::post('/request', [LeadController::class, 'store'])->name('solar.request');

// Admin Dashboard Routes - Add auth middleware for production
// Database Initialization Route (Run once if artisan is unavailable)
Route::get('/init-db', function () {
    try {
        Artisan::call('migrate:fresh', ['--seed' => true, '--force' => true]);
        return "Database initialized and seeded successfully!\n" . Artisan::output();
    } catch (\Exception $e) {
        return "Error: " . $e->getMessage();
    }
});

Route::prefix('admin')->middleware(['auth'])->group(function () {
    Route::get('/leads', [AdminLeadController::class, 'index'])->name('admin.leads.index');
    Route::get('/leads/{id}', [AdminLeadController::class, 'show'])->name('admin.leads.show');
    Route::patch('/leads/{id}/status', [AdminLeadController::class, 'updateStatus'])->name('admin.leads.updateStatus');
});

// Auth Routes (Usually handled by Breeze)
require __DIR__.'/auth.php';
