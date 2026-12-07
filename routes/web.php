<?php

use App\Http\Controllers\Admin\AdminFacilityController;
use App\Http\Controllers\Admin\AdminWarkopController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\WarkopPublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [WarkopPublicController::class, 'index'])->name('warkops.index');

Route::get('/warkops/{warkop}', [WarkopPublicController::class, 'show'])->name('warkops.show');
Route::post('/warkops/{warkop}/reports', [WarkopPublicController::class, 'storeReport'])->name('warkops.reports.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::resource('warkops', AdminWarkopController::class)->except(['show']);
    Route::get('facilities', [AdminFacilityController::class, 'index'])->name('facilities.index');
    Route::post('facilities', [AdminFacilityController::class, 'store'])->name('facilities.store');
    Route::put('facilities/{facility}', [AdminFacilityController::class, 'update'])->name('facilities.update');
    Route::delete('facilities/{facility}', [AdminFacilityController::class, 'destroy'])->name('facilities.destroy');
});
