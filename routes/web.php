<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CertificationController;

Route::get('/', [CertificationController::class, 'index'])->name('certification.index');
Route::get('/profil', [CertificationController::class, 'profil'])->name('profil');
Route::get('/skema-tuk', [CertificationController::class, 'skema'])->name('skema');
Route::get('/syarat-alur', [CertificationController::class, 'alur'])->name('alur');
Route::get('/layanan', [CertificationController::class, 'layanan'])->name('layanan');
Route::get('/faq-kontak', [CertificationController::class, 'faq'])->name('faq');
Route::post('/pendaftaran', [CertificationController::class, 'store'])->name('certification.store');
Route::post('/lacak-status', [CertificationController::class, 'track'])->name('certification.track');
