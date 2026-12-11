<?php

use App\Http\Controllers\BinTypeController;
use App\Http\Controllers\Controller;
use App\Http\Controllers\IotMonitorController;
use App\Http\Controllers\LocationHistoryController;
use App\Http\Controllers\LocationController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;


Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::middleware('auth')->group(function () {
    Route::get('/admin', [LocationHistoryController::class, 'admin'])->name('admin.home');
});

Route::resource('bin_types', BinTypeController::class);
Route::resource('IotMonitor', IotMonitorController::class);
Route::resource('location_history', LocationHistoryController::class);
Route::resource('location', LocationController::class);

Route::get('/', [LocationHistoryController::class, 'index'])->name('home');

Route::get('/area', [LocationController::class, 'area'])->name('area.area');
Route::get('/public_area', [LocationController::class, 'public'])->name('area.public');

Route::get('/trashbin', [LocationController::class, 'trashbin'])->name('area.trashbin');
Route::post('/trashbin/update/{device_id}', [LocationController::class, 'updateTrashbin'])->name('trashbin.update');
Route::delete('/trashbin/delete/{device_id}', [LocationController::class, 'deleteTrashbin'])->name('trashbin.delete');


Route::get('/dashboard_setting', [BinTypeController::class, 'index']);
Route::post('/add_location', [LocationController::class, 'create'])->name('add_location');
Route::post('/edit_del_location/{id}', [LocationController::class, 'edit'])->name('edit_del_location');
Route::post('/add_bintype', [BinTypeController::class, 'create'])->name('add_bintype');
Route::post('/edit_del_bintype/{id}', [BinTypeController::class, 'edit'])->name('edit_del_bintype');

// Route::get('/area', function () {
//     return view('area');
// });

Route::get('/area/{id}', [LocationController::class, 'show'])->name('area.detail');
Route::get('/public/{id}', [LocationController::class, 'showPublic'])->name('area.publicDetail');

Route::get('/attention-trash', [LocationController::class, 'attention'])->name('area.attention');
Route::post('/attention-trash/update-status/{device_id}', [LocationController::class, 'updateStatus'])->name('attention.updateStatus');
