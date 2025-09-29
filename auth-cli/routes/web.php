<?php

use App\Http\Controllers\Auth\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('login', [AuthController::class, 'login'])->name('login');

Route::get('logout', [AuthController::class, 'destroy'])->name('logout');

Route::get('auth/callback', [AuthController::class, 'authCallback'])->name('auth-callback');

Route::get('user', [AuthController::class, 'userinfo'])->name('userinfo');
