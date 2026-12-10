<?php

use App\Http\Controllers\StudentClassController;
use Illuminate\Support\Facades\Route;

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
// BULK WEB ROUTES
// =========================
Route::get(
    '/studentclass/bulk',
    [StudentClassController::class, 'bulkCreate']
)->name('studentclass.bulkCreate');

Route::post(
    '/studentclass/bulk-store',
    [StudentClassController::class, 'bulkStore']
)->name('studentclass.bulkStore');

// =========================
// API ROUTES
// =========================
Route::prefix('api')->group(function () {

    // GET ALL
    Route::get('/student-class', [StudentClassController::class, 'apiIndex']);

    // CREATE
    Route::post('/student-class', [StudentClassController::class, 'store']);

    // BULK ASSIGN
    Route::post(
        '/student-class/bulk',
        [StudentClassController::class, 'bulkStore']
    );

    // GET ONE
    Route::get('/student-class/{id}', [StudentClassController::class, 'apiShow']);

    // UPDATE
    Route::put('/student-class/{id}', [StudentClassController::class, 'update']);

    // DELETE
    Route::delete('/student-class/{id}', [StudentClassController::class, 'destroy']);

});
