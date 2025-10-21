<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

Route::get('/', [CustomerController::class, 'index'])->name('customer.index');
Route::get('/create', [CustomerController::class, 'create'])->name('customer.create');
Route::post('/store', [CustomerController::class, 'store'])->name('customer.store');
Route::get('/edit/{id}', [CustomerController::class, 'edit']);
Route::post('/update/{id}', [CustomerController::class, 'update']);
Route::post('/delete/{id}', [CustomerController::class, 'delete']);

// Middleware sebagai guest (sebelum login)
Route::middleware('guest')->group(function(){
    Route::get('/register', [AuthController::class, 'createRegister']);
    Route::post('/register', [AuthController::class, 'storeRegister']);
    Route::get('/login', [AuthController::class, 'createLogin'])->name("auth.login");
    Route::post('/login', [AuthController::class, 'storeLogin']);
});

// Middleware untuk user yang sudah login
Route::middleware('auth')->group(function (): void {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [AuthController::class, 'logout'])->name('auth.logout');
});
