<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LearningPlaceController;
use App\Http\Controllers\ManagerDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');

    Route::get('/registrasi', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/registrasi', [AuthController::class, 'register'])->name('register.store');
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

Route::get('/akses-ditolak', [AuthController::class, 'accessDenied'])->name('access.denied');

Route::middleware(['auth', 'role:pelajar,relawan,pengelola,admin'])->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
});

Route::middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/dashboard/admin', [AdminDashboardController::class, 'index'])->name('dashboard.admin');
    Route::post('/dashboard/admin/tempat-belajar/{learningLocation}/verifikasi', [AdminDashboardController::class, 'verifyLocation'])
        ->name('admin.locations.verify');
    Route::patch('/dashboard/admin/laporan-bantuan/{learningNeed}', [AdminDashboardController::class, 'updateNeedStatus'])
        ->name('admin.needs.update');
    Route::post('/dashboard/admin/akun', [AdminDashboardController::class, 'storeUser'])
        ->name('admin.users.store');
    Route::put('/dashboard/admin/akun/{account}', [AdminDashboardController::class, 'updateUser'])
        ->name('admin.users.update');
    Route::delete('/dashboard/admin/akun/{account}', [AdminDashboardController::class, 'destroyUser'])
        ->name('admin.users.destroy');
});

Route::middleware(['auth', 'role:pengelola'])->group(function (): void {
    Route::get('/dashboard/pengelola', [ManagerDashboardController::class, 'index'])->name('dashboard.pengelola');
    Route::post('/dashboard/pengelola/tempat-belajar', [ManagerDashboardController::class, 'storeLocation'])
        ->name('manager.locations.store');
    Route::put('/dashboard/pengelola/tempat-belajar/{learningLocation}', [ManagerDashboardController::class, 'updateLocation'])
        ->name('manager.locations.update');
    Route::post('/dashboard/pengelola/laporan-kebutuhan', [ManagerDashboardController::class, 'storeNeed'])
        ->name('manager.needs.store');
});

Route::middleware(['auth', 'role:relawan,admin'])->group(function (): void {
    Route::get('/dashboard/relawan', [DashboardController::class, 'index'])->name('dashboard.relawan');
});

Route::middleware(['auth', 'role:pelajar,admin'])->group(function (): void {
    Route::get('/dashboard/pelajar', [DashboardController::class, 'index'])->name('dashboard.pelajar');
});

Route::get('/tempat-belajar', [LearningPlaceController::class, 'index'])
    ->name('learning-places.index');
Route::get('/tempat-belajar/{slug}', [LearningPlaceController::class, 'show'])
    ->name('learning-places.show');
Route::post('/tempat-belajar/{slug}/laporkan', [LearningPlaceController::class, 'report'])
    ->name('learning-places.report');
