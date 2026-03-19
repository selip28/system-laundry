<?php

use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::resource('cabang', App\Http\Controllers\CabangController::class);
});