<?php

use App\Http\Controllers\Api\BookingController;
use App\Http\Controllers\Api\CustomerController;
use App\Http\Controllers\Api\FranchiseApplicationController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/bookings', [BookingController::class, 'store']);
    Route::post('/franchise-applications', [FranchiseApplicationController::class, 'store']);

    Route::middleware('auth')->group(function () {
        Route::get('/bookings', [BookingController::class, 'index']);
        Route::get('/bookings/{booking}', [BookingController::class, 'show']);
        Route::get('/customers', [CustomerController::class, 'index']);
        Route::get('/customers/{customer}', [CustomerController::class, 'show']);
        Route::get('/franchise-applications', [FranchiseApplicationController::class, 'index']);
        Route::get('/franchise-applications/{franchise_application}', [FranchiseApplicationController::class, 'show']);
    });
});
