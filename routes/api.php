<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CarController;
use App\Http\Controllers\Api\ParkingLotController;
use App\Http\Controllers\Api\ReservationController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    Route::apiResource('users', UserController::class);

    Route::get('cars', [CarController::class, 'index']);
    Route::post('cars', [CarController::class, 'store']);
    Route::patch('cars/{car}', [CarController::class, 'update']);
    Route::delete('cars/{car}', [CarController::class, 'destroy']);

    Route::get('parking-lots', [ParkingLotController::class, 'index']);
    Route::post('parking-lots', [ParkingLotController::class, 'store']);
    Route::put('parking-lots/{parkingLot}', [ParkingLotController::class, 'update']);
    Route::delete('parking-lots/{parkingLot}', [ParkingLotController::class, 'destroy']);
    Route::get('parking-lots/open', [ParkingLotController::class, 'open']);
    Route::get('parking-lots/availability', [ParkingLotController::class, 'availability']);

    Route::get('reservations', [ReservationController::class, 'index']);

    Route::post('parking-lots/{parkingLot}/reservations', [ReservationController::class, 'reservations']);

    Route::post('auth/login', [AuthController::class, 'loginUser']);
    Route::get('firstpage', [AuthController::class, 'firstpage']);
});
