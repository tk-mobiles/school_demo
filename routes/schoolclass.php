<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SchoolClassController;

// =========================
// WEB ROUTES
// =========================

Route::get('/schoolclass', [SchoolClassController::class, 'index'])
    ->name('schoolclass.index');

Route::get('/schoolclass/create', [SchoolClassController::class, 'create'])
    ->name('schoolclass.create');

Route::get('/schoolclass/{id}/edit', [SchoolClassController::class, 'edit'])
    ->name('schoolclass.edit');

// =========================
// API ROUTES
// =========================

Route::prefix('api')->group(function () {

    Route::get('/schoolclass', [SchoolClassController::class, 'apiIndex']);

    Route::post('/schoolclass', [SchoolClassController::class, 'store']);

    Route::get('/schoolclass/{id}', [SchoolClassController::class, 'apiShow']);

    Route::put('/schoolclass/{id}', [SchoolClassController::class, 'update']);

    Route::delete('/schoolclass/{id}', [SchoolClassController::class, 'destroy']);

});