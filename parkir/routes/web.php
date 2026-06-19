<?php

use App\Http\Controllers\LocationController;
use App\Http\Controllers\TransactionController;
use App\Http\Controllers\VehicleTypeController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/transactions');

Route::get('/locations', [LocationController::class, 'index'])->name('locations.index');
Route::get('/locations/create', [LocationController::class, 'create'])->name('locations.create');
Route::post('/locations', [LocationController::class, 'store'])->name('locations.store');
Route::get('/locations/{location}/edit', [LocationController::class, 'edit'])->name('locations.edit');
Route::put('/locations/{location}', [LocationController::class, 'update'])->name('locations.update');
Route::delete('/locations/{location}', [LocationController::class, 'destroy'])->name('locations.destroy');
Route::get('/locations/report', [LocationController::class, 'report'])->name('locations.report');

Route::get('/vehicle-types', [VehicleTypeController::class, 'index'])->name('vehicle-types.index');
Route::get('/vehicle-types/create', [VehicleTypeController::class, 'create'])->name('vehicle-types.create');
Route::post('/vehicle-types', [VehicleTypeController::class, 'store'])->name('vehicle-types.store');
Route::get('/vehicle-types/{vehicle_type}/edit', [VehicleTypeController::class, 'edit'])->name('vehicle-types.edit');
Route::put('/vehicle-types/{vehicle_type}', [VehicleTypeController::class, 'update'])->name('vehicle-types.update');
Route::delete('/vehicle-types/{vehicle_type}', [VehicleTypeController::class, 'destroy'])->name('vehicle-types.destroy');

Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
Route::post('/transactions', [TransactionController::class, 'store'])->name('transactions.store');
Route::post('/transactions/{transaction}/exit', [TransactionController::class, 'exit'])->name('transactions.exit');
Route::get('/transactions/{transaction}/ticket', [TransactionController::class, 'ticket'])->name('transactions.ticket');
Route::get('/transactions/history', [TransactionController::class, 'history'])->name('transactions.history');
Route::get('/transactions/report', [TransactionController::class, 'report'])->name('transactions.report');
