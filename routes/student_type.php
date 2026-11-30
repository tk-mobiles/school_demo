<?php

use App\Http\Controllers\StudentTypeController;
use Illuminate\Support\Facades\Route;

// =====================
// STUDENT TYPE WEB ROUTES
// =====================
Route::resource('student-types', StudentTypeController::class);


// =====================
// STUDENT TYPE API ROUTES
// =====================
Route::prefix('api')->group(function () {

    Route::get('/student-types', [StudentTypeController::class, 'apiIndex']);

    Route::post('/student-types', [StudentTypeController::class, 'store']);

    Route::get('/student-types/{id}', [StudentTypeController::class, 'show']);

    Route::put('/student-types/{id}', [StudentTypeController::class, 'update']);

    Route::delete('/student-types/{id}', [StudentTypeController::class, 'destroy']);

});