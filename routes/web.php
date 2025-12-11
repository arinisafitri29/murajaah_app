<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\RecordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HafalanController;

// Halaman awal
Route::get('/', function () {
    return view('welcome');
});

// Semua route di bawah hanya bisa diakses setelah login
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // CRUD Jadwal
    Route::resource('schedules', ScheduleController::class);

    // CRUD Record (murajaah)
    Route::resource('records', RecordController::class);

    // CRUD Hafalan
    Route::resource('hafalan', HafalanController::class);

    // Profile Routes ✨
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');           // ← HALAMAN CANTIK
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit'); // ← FORM EDIT
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
