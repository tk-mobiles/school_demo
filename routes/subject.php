<?php

use App\Http\Controllers\SubjectController;
use Illuminate\Support\Facades\Route;

// ==========================================
// SUBJECT WEB ROUTES
// ==========================================

Route::resource('subjects', SubjectController::class)
    ->only(['index', 'create', 'edit']);

// ==========================================
// SUBJECT API ROUTES
// ==========================================

Route::prefix('api')->group(function () {

    Route::get('/subjects', [SubjectController::class, 'apiIndex']);

    Route::get('/subjects/{id}', [SubjectController::class, 'apiShow']);

    Route::post('/subjects', [SubjectController::class, 'apiStore']);

    Route::put('/subjects/{id}', [SubjectController::class, 'apiUpdate']);

    Route::delete('/subjects/{id}', [SubjectController::class, 'apiDestroy']);

});
