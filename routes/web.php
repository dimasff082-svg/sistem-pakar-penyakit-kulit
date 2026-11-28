<?php

declare(strict_types=1);

use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\UserDiagnosisController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem Pakar Identifikasi Awal Penyakit Kulit
|--------------------------------------------------------------------------
| 13 Halaman Utama sesuai PRD Versi 2.0 Final
*/

// Halaman Publik
Route::get('/', [PublicPageController::class, 'home'])->name('home');
Route::get('/penyakit', [PublicPageController::class, 'diseases'])->name('diseases.index');

// Autentikasi Tamu (Guest)
Route::middleware('guest')->group(function (): void {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

// Autentikasi Keluar
Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// Halaman Pengguna (Role: USER)
Route::middleware(['auth', 'role:USER'])->group(function (): void {
    Route::get('/diagnosis', [UserDiagnosisController::class, 'index'])->name('diagnosis.index');
    Route::get('/diagnosis/{diagnosis}/hasil', [UserDiagnosisController::class, 'show'])->name('diagnosis.show');
    Route::get('/riwayat', [UserDiagnosisController::class, 'history'])->name('diagnosis.history');
    Route::delete('/riwayat/{diagnosis}', [UserDiagnosisController::class, 'destroy'])->name('diagnosis.destroy');
});

// Halaman Admin / Pakar Medis (Role: ADMIN_PAKAR)
Route::middleware(['auth', 'role:ADMIN_PAKAR'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/', [AdminDashboardController::class, 'dashboard'])->name('dashboard');
    Route::get('/penyakit', [AdminDashboardController::class, 'diseases'])->name('diseases');
    Route::get('/gejala', [AdminDashboardController::class, 'symptoms'])->name('symptoms');
    Route::get('/aturan', [AdminDashboardController::class, 'rules'])->name('rules');
    Route::get('/riwayat-diagnosis', [AdminDashboardController::class, 'diagnosisHistory'])->name('diagnosis-history');
    Route::get('/diagnosis', [AdminDashboardController::class, 'diagnoses'])->name('diagnoses');
    Route::get('/penanganan', [AdminDashboardController::class, 'careGuides'])->name('care-guides');
    Route::get('/pengguna', [AdminDashboardController::class, 'users'])->name('users');
});
