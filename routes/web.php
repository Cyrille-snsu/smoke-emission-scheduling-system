<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;

Route::get('/', function () {
    return view('home');
});

// Registration
Route::get('/register', [RegisterController::class, 'create'])->name('register');
Route::post('/register', [RegisterController::class, 'store']);

// Login
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store']);
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// Profile routes (auth required)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/vehicles', [ProfileController::class, 'storeVehicle'])->name('profile.vehicles.store');
    Route::delete('/profile/vehicles/{vehicle}', [ProfileController::class, 'destroyVehicle'])->name('profile.vehicles.destroy');
    
    // Schedule routes
    Route::resource('schedules', ScheduleController::class);
    Route::post('schedules/{schedule}/downpayment', [ScheduleController::class, 'processDownpayment'])->name('schedules.downpayment');
});

// Admin panel (basic) - protect with auth for now
Route::middleware('auth')->get('/admin', [\App\Http\Controllers\AdminController::class, 'index'])->name('admin.index');
Route::middleware('auth')->get('/admin/schedules/{schedule}', [\App\Http\Controllers\AdminController::class, 'show'])->name('admin.schedules.show');
Route::middleware('auth')->post('/admin/schedules/{schedule}/confirm', [\App\Http\Controllers\AdminController::class, 'confirm'])->name('admin.schedules.confirm');
Route::middleware('auth')->post('/admin/schedules/{schedule}/reject', [\App\Http\Controllers\AdminController::class, 'reject'])->name('admin.schedules.reject');
Route::middleware('auth')->delete('/admin/schedules/{schedule}', [\App\Http\Controllers\AdminController::class, 'destroy'])->name('admin.schedules.destroy');
