<?php

use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// =====================
// STUDENT WEB ROUTES
// =====================
Route::resource('students', StudentController::class);

// =====================
// STUDENT API ROUTES
// =====================
Route::prefix('api')->group(function () {

    Route::get('/students', [StudentController::class, 'apiIndex']);

    Route::post('/students', [StudentController::class, 'store']);

    Route::get('/students/{id}', [StudentController::class, 'show']);

    Route::put('/students/{id}', [StudentController::class, 'update']);

    Route::delete('/students/{id}', [StudentController::class, 'destroy']);

});