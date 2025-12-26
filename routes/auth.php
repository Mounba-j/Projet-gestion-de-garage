<?php

use Illuminate\Support\Facades\Route;

// Authentification routes
Route::middleware('guest')->group(function () {
    Route::get('login', function () {
        return view('auth.login');
    })->name('login');
    
    Route::post('login', function () {
        // Login logic
    })->name('login.store');

    Route::get('register', function () {
        return view('auth.register');
    })->name('register');
    
    Route::post('register', function () {
        // Register logic
    })->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('logout', function () {
        // Logout logic
    })->name('logout');
});
