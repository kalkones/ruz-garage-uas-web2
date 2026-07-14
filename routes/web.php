<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ServiceLogController;
use App\Http\Controllers\ServiceTypeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

// Redirect root ke halaman login
Route::get('/', fn () => redirect()->route('login'));

// ---------- Guest routes ----------
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// ---------- User routes (role: user) ----------
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'userDashboard'])->name('dashboard');

    Route::resource('vehicles', VehicleController::class);

    Route::get('/vehicles/{vehicle}/service-logs/create', [ServiceLogController::class, 'create'])->name('service-logs.create');
    Route::post('/vehicles/{vehicle}/service-logs', [ServiceLogController::class, 'store'])->name('service-logs.store');
    Route::get('/vehicles/{vehicle}/service-logs/{serviceLog}/edit', [ServiceLogController::class, 'edit'])->name('service-logs.edit');
    Route::put('/vehicles/{vehicle}/service-logs/{serviceLog}', [ServiceLogController::class, 'update'])->name('service-logs.update');
    Route::delete('/vehicles/{vehicle}/service-logs/{serviceLog}', [ServiceLogController::class, 'destroy'])->name('service-logs.destroy');
});

// ---------- Admin routes (role: admin) ----------
Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'adminDashboard'])->name('admin.dashboard');

    Route::resource('service-types', ServiceTypeController::class)->except(['show']);
    Route::resource('users', UserController::class)->only(['index', 'destroy']);
});
