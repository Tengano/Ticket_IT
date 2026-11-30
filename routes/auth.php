<?php

use App\Http\Controllers\Auth\DangKyController;
use App\Http\Controllers\Auth\DatLaiMatKhauController;
use App\Http\Controllers\Auth\DoiMatKhauController;
use App\Http\Controllers\Auth\GuiLienKetDatLaiMatKhauController;
use App\Http\Controllers\Auth\PhienDangNhapController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('register', [DangKyController::class, 'create'])
        ->name('register');

    Route::post('register', [DangKyController::class, 'store']);

    Route::get('login', [PhienDangNhapController::class, 'create'])
        ->name('login');

    Route::post('login', [PhienDangNhapController::class, 'store']);

    Route::get('forgot-password', [GuiLienKetDatLaiMatKhauController::class, 'create'])
        ->name('password.request');

    Route::post('forgot-password', [GuiLienKetDatLaiMatKhauController::class, 'store'])
        ->name('password.email');

    Route::get('reset-password/{token}', [DatLaiMatKhauController::class, 'create'])
        ->name('password.reset');

    Route::post('reset-password', [DatLaiMatKhauController::class, 'store'])
        ->name('password.store');
});

Route::middleware('auth')->group(function () {
    Route::put('password', [DoiMatKhauController::class, 'update'])->name('password.update');

    Route::post('logout', [PhienDangNhapController::class, 'destroy'])
        ->name('logout');
});
