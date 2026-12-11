<?php

use App\Http\Controllers\AnalyticalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProviderController;
use App\Http\Controllers\SummaryController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function(){
    Route::post('logout', [AuthController::class, 'logout']);

    Route::get('providers', [ProviderController::class, 'index']);
    Route::post('providers', [ProviderController::class, 'store']);
    Route::get('providers/{id}', [ProviderController::class, 'show']);
    Route::put('providers/{id}', [ProviderController::class, 'update']);
    Route::delete('providers/{id}', [ProviderController::class, 'destroy']);

    Route::get('providers/scores', [AnalyticalController::class, 'score']);
    Route::get('providers/ranking', [AnalyticalController::class, 'ranking']);
    Route::get('providers/problematic', [AnalyticalController::class, 'problematic']);

    Route::get('summary', [SummaryController::class, 'summary']);
});
