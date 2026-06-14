<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('/location', App\Http\Controllers\LocationController::class);
Route::resource('/transaction', App\Http\Controllers\TransactionController::class);
Route::resource('/vehicle_type', App\Http\Controllers\VehicleTypeController::class);