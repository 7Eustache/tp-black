<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {
    Route::apiResource('formations', \App\Http\Controllers\Api\FormationController::class)->only(['index', 'show']);
    Route::apiResource('niveaux', \App\Http\Controllers\Api\NiveauController::class)->only(['index']);
    Route::apiResource('inscriptions', \App\Http\Controllers\Api\InscriptionController::class)->only(['index', 'store']);
});

