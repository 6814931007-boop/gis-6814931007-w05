<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BuildingController;
use App\Http\Controllers\GalleryImageController;
use App\Http\Controllers\ShuttleVehicleController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/building', [BuildingController::class, 'index']);
Route::get('/gallery_image', [GalleryImageController::class, 'index']);
Route::get('/shuttle_vehicle', [ShuttleVehicleController::class, 'index']);
