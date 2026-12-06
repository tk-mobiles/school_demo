<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClassLevelController;


// =====================
// CLASS LEVEL WEB ROUTES
// =====================

Route::get('/class-levels', [ClassLevelController::class, 'index'])
    ->name('classlevels.index');

Route::get('/class-levels/create', [ClassLevelController::class, 'create'])
    ->name('classlevels.create');

Route::get('/class-levels/{id}/edit', [ClassLevelController::class, 'edit'])
    ->name('classlevels.edit');


// =====================
// CLASS LEVEL API ROUTES
// =====================

Route::prefix('api')->group(function () {

    Route::get('/class-levels', [ClassLevelController::class, 'apiIndex']);

    Route::post('/class-levels', [ClassLevelController::class, 'store']);

    Route::get('/class-levels/{id}', [ClassLevelController::class, 'apiShow']);

    Route::put('/class-levels/{id}', [ClassLevelController::class, 'update']);

    Route::delete('/class-levels/{id}', [ClassLevelController::class, 'destroy']);

});