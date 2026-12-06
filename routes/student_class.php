<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentClassController;

// =========================
// WEB ROUTES
// =========================
Route::get('/student-class', [StudentClassController::class, 'index'])
    ->name('studentclass.index');

Route::get('/student-class/create', [StudentClassController::class, 'create'])
    ->name('studentclass.create');

Route::get('/student-class/{id}/edit', [StudentClassController::class, 'edit'])
    ->name('studentclass.edit');

// =========================
// API ROUTES
// =========================
Route::prefix('api')->group(function () {

    Route::get('/student-class', [StudentClassController::class, 'apiIndex']);

    Route::post('/student-class', [StudentClassController::class, 'store']);

    Route::get('/student-class/{id}', [StudentClassController::class, 'apiShow']);

    Route::put('/student-class/{id}', [StudentClassController::class, 'update']);

    Route::delete('/student-class/{id}', [StudentClassController::class, 'destroy']);

});