<?php

use App\Http\Controllers\RoomController;
use Illuminate\Support\Facades\Route;

// =====================
// ROOM WEB ROUTES
// =====================

Route::middleware('auth')->group(function () {

    Route::get('/rooms', [RoomController::class, 'index'])
        ->name('rooms.index');

    Route::get('/rooms/create', [RoomController::class, 'create'])
        ->name('rooms.create');

    Route::get('/rooms/{id}/edit', [RoomController::class, 'edit'])
        ->name('rooms.edit');

});

// =====================
// ROOM API ROUTES
// =====================

Route::prefix('api')->group(function () {

    Route::get('/rooms', [RoomController::class, 'apiIndex']);

    Route::get('/rooms/school-classes', [RoomController::class, 'apiSchoolClasses']);

    Route::get('/rooms/{id}', [RoomController::class, 'apiShow']);

    Route::post('/rooms', [RoomController::class, 'apiStore']);

    // Update all rooms belonging to the same school class
    Route::put('/rooms/{id}', [RoomController::class, 'apiUpdate']);

    Route::delete('/rooms/{id}', [RoomController::class, 'apiDestroy']);

});
