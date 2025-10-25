<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FarmerController;
use App\Http\Controllers\CropController;
use App\Http\Controllers\ProgressLogController;
use App\Http\Controllers\WelcomeController;
use App\Http\Controllers\StatsController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WelcomeController::class, 'index'])->name('welcome');

// Public stats endpoint for landing page polling
Route::get('/stats/summary', [StatsController::class, 'summary'])->name('stats.summary');

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Farmers Monitoring System Routes
    Route::resource('farmers', FarmerController::class);
    Route::resource('crops', CropController::class);
    Route::resource('progress-logs', ProgressLogController::class);

    // Static pages
    Route::view('/help', 'static.help')->name('help');
    Route::view('/about', 'static.about')->name('about');
});
require __DIR__.'/auth.php';
