<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IotMonitorController;
use App\Http\Controllers\WasteReadingController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/iotMonitor', [IotMonitorController::class, 'storeStreamData']);
Route::post('/waste-readings/{id}/actual-weight', [WasteReadingController::class, 'recordActualWeight']);
Route::get('/waste-categories', [WasteReadingController::class, 'categories']);
