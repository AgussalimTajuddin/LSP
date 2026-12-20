<?php

use App\Http\Controllers\Admin\AdminAuthController;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\CertificationController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CertificationController::class, 'index'])->name('certification.index');
Route::get('/profil', [CertificationController::class, 'profil'])->name('profil');
Route::get('/skema-tuk', [CertificationController::class, 'skema'])->name('skema');
Route::get('/syarat-alur', [CertificationController::class, 'alur'])->name('alur');
Route::get('/layanan', [CertificationController::class, 'layanan'])->name('layanan');
Route::get('/faq-kontak', [CertificationController::class, 'faq'])->name('faq');
Route::post('/pendaftaran', [CertificationController::class, 'store'])->name('certification.store');
Route::post('/lacak-status', [CertificationController::class, 'track'])->name('certification.track');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/login', [AdminAuthController::class, 'create'])->name('login');
    Route::post('/login', [AdminAuthController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');

    Route::middleware(['auth', 'admin'])->group(function () {
        Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');
        Route::post('/applicants/{registrationNumber}/status', [AdminDashboardController::class, 'updateStatus'])
            ->name('applicants.status');
        Route::post('/logout', [AdminAuthController::class, 'destroy'])->name('logout');
    });
});
