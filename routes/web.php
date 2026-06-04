<?php

use App\Http\Controllers\GeneralConsentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Root - arahkan ke login (atau dashboard jika sudah login)
Route::get('/', function () {
    return redirect()->route(auth()->check() ? 'dashboard' : 'login');
});

// Auth - rate limit login attempts
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('throttle:5,1');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit')->middleware('throttle:5,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Semua fitur memerlukan login
Route::middleware(['auth'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard/consent-forms', [DashboardController::class, 'consentForms'])->name('dashboard.consent-forms');
    Route::get('/dashboard/consent-forms/{consentForm}', [DashboardController::class, 'showConsentForm'])->name('dashboard.consent-forms.show');
    Route::get('/dashboard/consent-forms/{consentForm}/edit', [DashboardController::class, 'editConsentForm'])->name('dashboard.consent-forms.edit');
    Route::put('/dashboard/consent-forms/{consentForm}', [DashboardController::class, 'updateConsentForm'])->name('dashboard.consent-forms.update');
    Route::delete('/dashboard/consent-forms/{consentForm}', [DashboardController::class, 'destroyConsentForm'])->name('dashboard.consent-forms.destroy');
    Route::get('/dashboard/consent-forms/{consentForm}/pdf', [DashboardController::class, 'downloadPdf'])->name('dashboard.consent-forms.pdf');

    // Form General Consent (mengisi) - rate limit form submissions
    Route::get('/consent/create', [GeneralConsentController::class, 'create'])->name('consent.create');
    Route::post('/consent/store', [GeneralConsentController::class, 'store'])->name('consent.store')->middleware('throttle:10,1');
    Route::get('/consent/{consentForm}/success', [GeneralConsentController::class, 'success'])->name('consent.success');
    Route::get('/consent/{consentForm}/pdf', [GeneralConsentController::class, 'pdf'])->name('consent.pdf');

    // User Management (admin only)
    Route::get('/dashboard/users', [UserController::class, 'index'])->name('dashboard.users');
    Route::post('/dashboard/users', [UserController::class, 'store'])->name('dashboard.users.store');
    Route::delete('/dashboard/users/{user}', [UserController::class, 'destroy'])->name('dashboard.users.destroy');
});
