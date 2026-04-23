<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\AuthController;

// Landing page simply redirects to login
Route::get('/', function () {
    return redirect()->route('login');
});

// --- GUEST ROUTES (Only accessible if NOT logged in) ---
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// --- PROTECTED ROUTES (Only accessible IF logged in) ---
Route::middleware('auth')->group(function () {
    
    // Logout Route
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    
    // Employee CRUD
    Route::resource('employees', EmployeeController::class);
});
