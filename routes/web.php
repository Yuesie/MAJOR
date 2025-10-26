<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\RiskControlController;
use App\Http\Controllers\MahRegisterController;
use App\Http\Controllers\BarrierAssessmentController;
use Illuminate\Support\Facades\Route;

// Biarkan route 'Auth' di luar. 
Auth::routes(['register' => false]); // Menonaktifkan pendaftaran


// --- GRUP UNTUK HALAMAN YANG WAJIB LOGIN ---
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

    // ==========================================================
    // ==> (PERBAIKAN) NAMA CONTROLLER SUDAH BENAR <==
    // ==========================================================
    Route::get('barrier-assessments/print-pdf', [BarrierAssessmentController::class, 'printPdf'])
        ->name('barrier-assessments.print-pdf');

    // Baru daftarkan resource-nya
    Route::resource('mah-register', MahRegisterController::class);
    Route::resource('risk-control', RiskControlController::class);
    Route::resource('barrier-assessments', BarrierAssessmentController::class);
});
