<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/guides', [\App\Http\Controllers\Api\GuideController::class, 'list']);
Route::post('/bookings', [\App\Http\Controllers\Api\HuntingBookingController::class, 'create']);
