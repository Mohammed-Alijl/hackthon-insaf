<?php

use Illuminate\Support\Facades\Route;

require __DIR__.'/public.php';

Route::prefix('lawyer')->name('lawyer.')->group(__DIR__.'/lawyer.php');
