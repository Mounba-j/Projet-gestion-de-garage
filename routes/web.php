

<?php

use Illuminate\Support\Facades\Route;
use App\Models\Vehicule;
use App\Models\Reparation;
use App\Models\Technicien;

Route::get('/', function () {
    return view('dashboard', [
        'vehiculesCount' => Vehicule::count(),
        'reparationsCount' => Reparation::count(),
        'techniciensCount' => Technicien::count(),
    ]);
})->name('dashboard');

Route::resource('vehicules', App\Http\Controllers\VehiculeController::class);
Route::resource('reparations', App\Http\Controllers\ReparationController::class);
Route::resource('techniciens', App\Http\Controllers\TechnicienController::class);    

