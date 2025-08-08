<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuranController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/fetch-quran-data', [QuranController::class, 'fetchQuranData']);
Route::post('/fetch-quran-data', [QuranController::class, 'fetchQuranData']);
Route::get('/fetch-quran-chunk', [QuranController::class, 'fetchQuranChunk']);
Route::get('/fetch-single-surah', [QuranController::class, 'fetchSingleSurah']);
Route::get('/test-quran', [QuranController::class, 'testQuranApi']);
Route::get('/quran-status', [QuranController::class, 'getStatus']);
Route::get('/quran-instructions', [QuranController::class, 'getInstructions']);
