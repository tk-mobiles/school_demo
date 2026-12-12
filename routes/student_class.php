<?php

use App\Http\Controllers\StudentClassController;
use Illuminate\Support\Facades\Route;

// ==========================================
// STUDENT CLASS WEB ROUTES
// ==========================================

Route::middleware('auth')->group(function () {

    Route::get('/student-class', [StudentClassController::class, 'index'])
        ->name('studentclass.index');

    Route::get('/studentclass/bulk', [StudentClassController::class, 'bulkCreate'])
        ->name('studentclass.bulkCreate');
    Route::post('/student-class/bulk', [StudentClassController::class, 'bulkStore'])
        ->name('studentclass.bulkStore');

    Route::get('/student-class/{id}/edit', [StudentClassController::class, 'edit'])
        ->name('studentclass.edit');

});

// ==========================================
// STUDENT CLASS API ROUTES
// ==========================================

Route::prefix('api')->middleware('auth')->group(function () {

    Route::get('/student-class', [StudentClassController::class, 'apiIndex']);

    Route::post('/student-class/bulk', [StudentClassController::class, 'bulkStore']);

    Route::get('/student-class/{id}', [StudentClassController::class, 'apiShow']);

    Route::put('/student-class/{id}', [StudentClassController::class, 'update']);

    Route::delete('/student-class/{id}', [StudentClassController::class, 'destroy']);

});
