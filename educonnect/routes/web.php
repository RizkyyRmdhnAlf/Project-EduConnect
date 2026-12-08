<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AssistanceOfferController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LearningPlaceController;
use App\Http\Controllers\ManagerDashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\VolunteerActivityController;
use App\Http\Controllers\VolunteerProfileController;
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
    Route::get('/profil', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::patch('/penawaran/{offer}/status', [AssistanceOfferController::class, 'updateStatus'])
        ->name('assistance-offers.update-status');
});

Route::middleware(['auth', 'role:admin'])->group(function (): void {
    Route::get('/dashboard/admin', [AdminDashboardController::class, 'index'])->name('dashboard.admin');

    Route::prefix('dashboard/admin')->name('admin.')->group(function (): void {
        Route::get('/tempat-belajar', [AdminDashboardController::class, 'locations'])
            ->name('locations.index');
        Route::get('/akun', [AdminDashboardController::class, 'accounts'])
            ->name('accounts.index');
        Route::get('/laporan', [AdminDashboardController::class, 'needs'])
            ->name('needs.index');
        Route::get('/bantuan', [AdminDashboardController::class, 'offers'])
            ->name('offers.index');
        Route::post('/tempat-belajar/{learningLocation}/verifikasi', [AdminDashboardController::class, 'verifyLocation'])
            ->name('locations.verify');
        Route::post('/akun', [AdminDashboardController::class, 'storeAccount'])->name('accounts.store');
        Route::get('/akun/{account}/edit', [AdminDashboardController::class, 'editAccount'])->name('accounts.edit');
        Route::put('/akun/{account}', [AdminDashboardController::class, 'updateAccount'])->name('accounts.update');
        Route::delete('/akun/{account}', [AdminDashboardController::class, 'deleteAccount'])->name('accounts.destroy');
        Route::patch('/laporan/{learningNeed}/status', [AdminDashboardController::class, 'updateNeedStatus'])
            ->name('needs.status');
        Route::patch('/bantuan/{assistanceOffer}/status', [AdminDashboardController::class, 'updateOfferStatus'])
            ->name('offers.status');
    });
});

Route::middleware(['auth', 'role:pengelola'])->group(function (): void {
    Route::get('/dashboard/pengelola', [ManagerDashboardController::class, 'index'])->name('dashboard.pengelola');
    Route::get('/dashboard/pengelola/tempat-belajar', [ManagerDashboardController::class, 'locations'])
        ->name('manager.locations.index');
    Route::get('/dashboard/pengelola/tempat-belajar/tambah', [ManagerDashboardController::class, 'createLocation'])
        ->name('manager.locations.create');
    Route::post('/dashboard/pengelola/tempat-belajar', [ManagerDashboardController::class, 'storeLocation'])
        ->name('manager.locations.store');
    Route::put('/dashboard/pengelola/tempat-belajar/{learningLocation}', [ManagerDashboardController::class, 'updateLocation'])
        ->name('manager.locations.update');
    Route::get('/dashboard/pengelola/kebutuhan', [ManagerDashboardController::class, 'needs'])
        ->name('manager.needs.index');
    Route::post('/dashboard/pengelola/laporan-kebutuhan', [ManagerDashboardController::class, 'storeNeed'])
        ->name('manager.needs.store');
});

Route::middleware(['auth', 'role:relawan,admin'])->group(function (): void {
    Route::get('/dashboard/relawan', [DashboardController::class, 'index'])->name('dashboard.relawan');
});

Route::middleware(['auth', 'role:relawan'])->group(function (): void {
    Route::get('/relawan/kebutuhan', [ReportController::class, 'index'])
        ->name('relawan.needs.index');
    Route::get('/relawan/aktivitas', [VolunteerActivityController::class, 'index'])
        ->name('relawan.activity.index');
    Route::get('/relawan/profil', [VolunteerProfileController::class, 'show'])
        ->name('relawan.profile.show');
    Route::get('/relawan/profil/edit', [VolunteerProfileController::class, 'edit'])
        ->name('relawan.profile.edit');
    Route::patch('/relawan/profil', [VolunteerProfileController::class, 'update'])
        ->name('relawan.profile.update');

    Route::get('/relawan/penawaran', [AssistanceOfferController::class, 'index'])
        ->name('assistance-offers.index');
    Route::post('/relawan/penawaran', [AssistanceOfferController::class, 'storeStandalone'])
        ->name('assistance-offers.store');
    Route::get('/laporan/{report}/penawaran/buat', [AssistanceOfferController::class, 'create'])
        ->name('reports.offers.create');
    Route::post('/laporan/{report}/penawaran', [AssistanceOfferController::class, 'store'])
        ->name('reports.offers.store');
});

Route::get('/penawaran-bantuan', [AssistanceOfferController::class, 'publicIndex'])
    ->name('assistance-offers.public');

Route::post('/penawaran/{offer}/terima', [AssistanceOfferController::class, 'accept'])
    ->middleware(['auth', 'role:pelajar,pengelola,admin'])
    ->name('assistance-offers.accept');

Route::middleware(['auth', 'role:pelajar,admin'])->group(function (): void {
    Route::get('/dashboard/pelajar', [DashboardController::class, 'index'])->name('dashboard.pelajar');
});

Route::get('/tempat-belajar', [LearningPlaceController::class, 'index'])
    ->name('learning-places.index');
Route::get('/tempat-belajar/{slug}', [LearningPlaceController::class, 'show'])
    ->name('learning-places.show');
Route::post('/tempat-belajar/{slug}/laporkan', [LearningPlaceController::class, 'report'])
    ->name('learning-places.report');

// Laporan Kebutuhan Pendidikan
Route::get('/laporan', [ReportController::class, 'index'])
    ->name('reports.index');

Route::middleware(['auth', 'role:pelajar,admin'])->group(function (): void {
    Route::get('/laporan/buat', [ReportController::class, 'create'])
        ->name('reports.create');
    Route::post('/laporan', [ReportController::class, 'store'])
        ->name('reports.store');
    Route::patch('/laporan/{report}/status', [ReportController::class, 'updateStatus'])
        ->name('reports.update-status');
});

Route::get('/laporan/{report}', [ReportController::class, 'show'])
    ->name('reports.show');
