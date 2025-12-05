<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;

// Halaman awal
Route::get('/', function () {
    return view('welcome');
});

// Semua route di bawah hanya bisa diakses setelah login
Route::middleware(['auth'])->group(function () {

    // Dashboard pakai controller, bukan view statis
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // CRUD Jadwal
    Route::resource('schedules', ScheduleController::class);

    // CRUD Record
    Route::resource('records', RecordController::class);

    // Profile (bawaan breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// auth route
require __DIR__.'/auth.php';
