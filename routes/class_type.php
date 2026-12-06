<?php

use App\Http\Controllers\ClassTypeController;
use Illuminate\Support\Facades\Route;

// WEB ROUTES
Route::get('/class-types', [ClassTypeController::class, 'index'])
    ->name('classtypes.index');

Route::get('/class-types/create', [ClassTypeController::class, 'create'])
    ->name('classtypes.create');

Route::get('/class-types/{id}/edit', [ClassTypeController::class, 'edit'])
    ->name('classtypes.edit');

// API ROUTES
Route::prefix('api')->group(function () {

    Route::get('/class-types', [ClassTypeController::class, 'apiIndex']);

    Route::post('/class-types', [ClassTypeController::class, 'store']);

    Route::get('/class-types/{id}', [ClassTypeController::class, 'apiShow']);

    Route::put('/class-types/{id}', [ClassTypeController::class, 'update']);

    Route::delete('/class-types/{id}', [ClassTypeController::class, 'destroy']);

});
