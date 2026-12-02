<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\JobController;
use App\Http\Controllers\TalentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\KolProfileController;
use App\Http\Controllers\AdminController;

// Public routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
Route::get('/jobs/{id}', [JobController::class, 'show'])->name('jobs.show');
Route::get('/talents', [TalentController::class, 'index'])->name('talents.index');
Route::get('/talents/{id}', [TalentController::class, 'show'])->name('talents.show');
Route::get('/search', [HomeController::class, 'search'])->name('search');

// Auth routes (guest only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/register/select', [AuthController::class, 'showRoleSelect'])->name('register.select');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password/reset', [AuthController::class, 'resetPassword'])->name('password.update');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Profile Routes (Semua Role)
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile');
    Route::get('/profile/edit', [ProfileController::class, 'show'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');
    Route::put('/profile/email', [ProfileController::class, 'updateEmail'])->name('profile.email');
    Route::post('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatar');
    Route::put('/profile/brand', [ProfileController::class, 'updateBrand'])->name('profile.brand');
    Route::put('/profile/admin', [ProfileController::class, 'updateAdmin'])->name('profile.admin');

    // Dedicated KOL Profile Feature Actions
    Route::prefix('profile/kol')->name('kol.')->group(function () {
        Route::put('/personal', [KolProfileController::class, 'updatePersonal'])->name('profile.personal');
        Route::post('/socials', [KolProfileController::class, 'storeSocial'])->name('socials.store');
        Route::put('/socials/{id}', [KolProfileController::class, 'updateSocial'])->name('socials.update');
        Route::delete('/socials/{id}', [KolProfileController::class, 'destroySocial'])->name('socials.destroy');
        Route::post('/portfolios', [KolProfileController::class, 'storePortfolio'])->name('portfolios.store');
        Route::put('/portfolios/{id}', [KolProfileController::class, 'updatePortfolio'])->name('portfolios.update');
        Route::delete('/portfolios/{id}', [KolProfileController::class, 'destroyPortfolio'])->name('portfolios.destroy');
        Route::put('/collaborations/{id}', [KolProfileController::class, 'updateCollaboration'])->name('collaborations.update');
        Route::get('/mediakit', [KolProfileController::class, 'mediaKit'])->name('mediakit');
        Route::put('/account/password', [KolProfileController::class, 'updatePassword'])->name('account.password');
        Route::put('/account/email', [KolProfileController::class, 'updateEmail'])->name('account.email');
        Route::post('/account/avatar', [KolProfileController::class, 'updateAvatar'])->name('account.avatar');
        Route::put('/account/privacy', [KolProfileController::class, 'updatePrivacy'])->name('account.privacy');
    });

    // KOL & Brand routes
    Route::get('/dashboard', [HomeController::class, 'dashboard'])->name('dashboard');
    Route::post('/talents/{id}/hire', [TalentController::class, 'hire'])->name('talents.hire');
    Route::post('/jobs/{id}/apply', [JobController::class, 'apply'])->name('jobs.apply');
    Route::get('/my-applications', [JobController::class, 'myApplications'])->name('applications.index');

    // Admin routes
    Route::prefix('admin')->name('admin.')->middleware('can:admin')->group(function () {
        Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/jobs', [AdminController::class, 'jobs'])->name('jobs.index');
        Route::get('/jobs/create', [AdminController::class, 'createJob'])->name('jobs.create');
        Route::post('/jobs', [AdminController::class, 'storeJob'])->name('jobs.store');
        Route::post('/jobs/{id}/status', [AdminController::class, 'updateJobStatus'])->name('jobs.status');
        Route::get('/requests', [AdminController::class, 'requests'])->name('requests.index');
        Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications');
        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::get('/kols', [AdminController::class, 'kols'])->name('kols.index');
        Route::get('/kols/{id}', [AdminController::class, 'showKol'])->name('kols.show');
        Route::get('/brands', [AdminController::class, 'brands'])->name('brands.index');
        Route::post('/applications/{id}/status', [AdminController::class, 'updateApplicationStatus'])->name('applications.status');
    });
});
