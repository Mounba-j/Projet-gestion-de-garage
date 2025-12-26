<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VehiculeController;
use App\Http\Controllers\ReparationController;
use App\Http\Controllers\TechnicienController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Routes API - Vehicules
Route::apiResource('vehicules', VehiculeController::class);

// Routes API - Réparations
Route::apiResource('reparations', ReparationController::class);

// Routes API - Techniciens
Route::apiResource('techniciens', TechnicienController::class);
