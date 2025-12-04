<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;

Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'index'])->name('login');
    Route::post('login', [AuthController::class, 'login'])->name('login.post');
    Route::get('password/reset', [AuthController::class, 'showResetForm'])->name('password.request');
    Route::post('password/email', [AuthController::class, 'sendResetLink'])->name('password.email');
    Route::get('password/reset/{token}', [AuthController::class, 'showNewPasswordForm'])->name('password.reset');
    Route::post('password/reset', [AuthController::class, 'resetPassword'])->name('password.update');
});

Route::middleware('auth')->group(function () {
    Route::match(['get', 'post'], '/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('profile', [ProfileController::class, 'index'])->name('profile');
    Route::post('profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // User Management
    Route::prefix('users')->name('users')->controller(UserController::class)->group(function () {
        Route::get('/', 'index')->name('')->middleware('permission:VIEW_USERS');
        Route::get('/create', 'create')->name('.create')->middleware('permission:CREATE_USER');
        Route::post('/', 'store')->name('.store')->middleware('permission:CREATE_USER');
        Route::get('/{id}/edit', 'edit')->name('.edit')->middleware('permission:EDIT_USER');
        Route::put('/{id}', 'update')->name('.update')->middleware('permission:EDIT_USER');
        Route::delete('/{id}/delete', 'destroy')->name('.destroy')->middleware('permission:DELETE_USER');
    });

    // Role Management
    Route::prefix('roles')->name('roles')->controller(RoleController::class)->group(function () {
        Route::get('/', 'index')->name('')->middleware('permission:VIEW_ROLES');
        Route::get('/create', 'create')->name('.create')->middleware('permission:CREATE_ROLE');
        Route::post('/', 'store')->name('.store')->middleware('permission:CREATE_ROLE');
        Route::get('/{id}/edit', 'edit')->name('.edit')->middleware('permission:EDIT_ROLE');
        Route::put('/{id}', 'update')->name('.update')->middleware('permission:EDIT_ROLE');
        Route::delete('/{id}/delete', 'destroy')->name('.destroy')->middleware('permission:DELETE_ROLE');
    });

    // Main Page Route
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
});
