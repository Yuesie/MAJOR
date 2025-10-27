<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RiskControlController;
use App\Http\Controllers\MahRegisterController;
use App\Http\Controllers\BarrierAssessmentController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

// Menonaktifkan pendaftaran (register) bawaan Laravel
Auth::routes(['register' => false]); 

// --- OVERRIDE RUTE LOGIN (MENGGUNAKAN VIEW KUSTOM) ---
// Rute ini harus didefinisikan setelah Auth::routes() agar menimpa view form login bawaan.
Route::get('/login', function () {
    // Pastikan view ini ada di resources/views/auth/custom-login.blade.php
    return view('auth.custom-login'); 
})->name('login');
// --------------------------------------------------------


// --- GRUP UNTUK HALAMAN YANG WAJIB LOGIN (Middleware 'auth') ---
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/home', [DashboardController::class, 'index'])->name('home');

    // --- BAGIAN MAH REGISTER ---
    Route::get('/mah-register/print-pdf', [MahRegisterController::class, 'printPdf'])
        ->name('mah-register.printPdf');

    // --- BAGIAN RISK CONTROL ---
    Route::get('risk-control/print-pdf', [RiskControlController::class, 'printPdf'])
        ->name('risk-control.print-pdf');

    // --- BAGIAN BARRIER ASSESSMENT ---
    Route::get('barrier-assessments/print-pdf', [BarrierAssessmentController::class, 'printPdf'])
        ->name('barrier-assessments.print-pdf');

    // Daftarkan resource-nya
    Route::resource('mah-register', MahRegisterController::class);
    Route::resource('risk-control', RiskControlController::class);
    Route::resource('barrier-assessments', BarrierAssessmentController::class);
});