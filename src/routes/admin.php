<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\LoginController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest:admin')->controller(LoginController::class)->group(function () {
    Route::get('login', 'login')->name('login');
    Route::post('login', 'authenticate')
        ->middleware('throttle:5,1') // prevent attack
        ->name('authenticate');
});

Route::middleware('auth:admin')->group(function () {

    // Admin Dashboard → Welcome Page
    Route::get('/', function () {
        return view('welcome');
    })->name('index');

    Route::get('{admin}/edit', [AdminController::class, 'edit'])->name('edit');
    Route::put('{admin}/update', [AdminController::class, 'update'])->name('update');

    // Admin Logout
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
});
