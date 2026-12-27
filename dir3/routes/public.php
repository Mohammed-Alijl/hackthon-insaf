<?php

use App\Http\Controllers\Citizen\LookupController;
use App\Http\Controllers\Citizen\ReportController;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');
Route::post('/lookup', [LookupController::class, 'store'])
    ->middleware('throttle:10,1')
    ->name('lookup');
Route::post('/reports', [ReportController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('reports.store');
