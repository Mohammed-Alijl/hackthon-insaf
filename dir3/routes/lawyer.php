<?php

use App\Http\Controllers\Lawyer\EvidenceController;
use App\Http\Controllers\Lawyer\LawyerAuthController;
use App\Http\Controllers\Lawyer\ReportController;
use Illuminate\Support\Facades\Route;

Route::get('login', [LawyerAuthController::class, 'create'])->name('login');
Route::post('login', [LawyerAuthController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('login.store');
Route::post('logout', [LawyerAuthController::class, 'destroy'])->name('logout');

Route::middleware(['auth', 'lawyer'])->group(function (): void {
    Route::get('/', fn () => redirect()->route('lawyer.reports.index'))->name('home');
    Route::get('reports', [ReportController::class, 'index'])->name('reports.index');
    Route::get('reports/{report}', [ReportController::class, 'show'])->name('reports.show');
    Route::patch('reports/{report}/review', [ReportController::class, 'review'])->name('reports.review');
    Route::get('evidences/{evidence}', [EvidenceController::class, 'show'])->name('evidences.show');
});
