<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DriverController;
use App\Http\Controllers\LineController;
use App\Http\Controllers\LineStationController;
use App\Http\Controllers\StationController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VehicleController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [AuthController::class, 'create'])->name('login');
    Route::post('/login', [AuthController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::get('/', DashboardController::class)->name('dashboard');
    Route::post('/logout', [AuthController::class, 'destroy'])->name('logout');

    Route::get('lines/{line}/stations', [LineStationController::class, 'edit'])->name('lines.stations.edit');
    Route::post('lines/{line}/stations', [LineStationController::class, 'store'])->name('lines.stations.store');
    Route::post('lines/{line}/stations/attach', [LineStationController::class, 'attach'])->name('lines.stations.attach');
    Route::delete('lines/{line}/stations/{station}', [LineStationController::class, 'destroy'])->name('lines.stations.destroy');

    Route::resource('lines', LineController::class)->except('show');
    Route::resource('stations', StationController::class)->except('show');
    Route::resource('vehicles', VehicleController::class)->except('show');
    Route::resource('drivers', DriverController::class)->except('show');
    Route::resource('users', UserController::class)->except('show');
});
