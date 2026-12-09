<?php

use App\Http\Controllers\Admin\EmployeeController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return Auth::check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [AttendanceController::class, 'index'])->name('dashboard');

    Route::post('/absen/masuk', [AttendanceController::class, 'checkIn'])->name('absen.masuk');
    Route::post('/absen/pulang', [AttendanceController::class, 'checkOut'])->name('absen.pulang');

    Route::middleware(['admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::resource('employees', EmployeeController::class)->except(['show']);
    });

    // Rute profil bawaan Breeze
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';