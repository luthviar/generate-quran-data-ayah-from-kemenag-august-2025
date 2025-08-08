<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuranController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/fetch-quran-data', [QuranController::class, 'fetchQuranData']);
Route::post('/fetch-quran-data', [QuranController::class, 'fetchQuranData']);
Route::get('/test-quran', [QuranController::class, 'testQuranApi']);
Route::get('/quran-status', [QuranController::class, 'getStatus']);
