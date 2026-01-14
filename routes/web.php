<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\AuthController;

Route::get('/register', [App\Http\Controllers\Auth\AuthController::class, 'register_form'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\AuthController::class, 'register'])->name('register.post');

Route::get('/login', [App\Http\Controllers\Auth\AuthController::class, 'login_form'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\AuthController::class, 'login'])->name('login.post');

Route::middleware(['auth'])->get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');


Route::post('/logout', [App\Http\Controllers\Auth\AuthController::class, 'logout'])->name('logout');
