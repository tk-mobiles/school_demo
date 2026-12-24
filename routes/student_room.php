<?php

use App\Http\Controllers\StudentRoomController;
use Illuminate\Support\Facades\Route;

// =========================
// WEB ROUTES
// =========================
Route::middleware('auth')->group(function () {

    Route::get('/student-room', [StudentRoomController::class, 'index'])
        ->name('studentroom.index');

    Route::get('/student-room/create', [StudentRoomController::class, 'create'])
        ->name('studentroom.create');

    Route::get('/student-room/{id}/edit', [StudentRoomController::class, 'edit'])
        ->name('studentroom.edit');

});

// =========================
// API ROUTES
// =========================
Route::prefix('api')->group(function () {

    Route::get('/student-room', [StudentRoomController::class, 'apiIndex']);

    Route::get('/student-room/class-types', [StudentRoomController::class, 'apiClassTypes']);

    Route::get('/student-room/defaults', [StudentRoomController::class, 'apiDefaults']);

    Route::get('/student-room/school-classes', [StudentRoomController::class, 'apiSchoolClasses']);

    Route::get('/student-room/rooms', [StudentRoomController::class, 'apiRooms']);

    Route::get('/student-room/students', [StudentRoomController::class, 'apiStudents']);

    // Bulk assign
    Route::post('/student-room/bulk', [StudentRoomController::class, 'bulkStore']);

    // Show / Update / Delete
    Route::get('/student-room/{id}', [StudentRoomController::class, 'apiShow']);

    Route::put('/student-room/{id}', [StudentRoomController::class, 'update']);

    Route::delete('/student-room/{id}', [StudentRoomController::class, 'destroy']);

});
