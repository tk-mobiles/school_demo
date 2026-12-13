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

    Route::get('/student-types', [StudentTypeController::class, 'apiIndex'])
        ->name('student-types.api.index');

    Route::post('/student-types', [StudentTypeController::class, 'store'])
        ->name('student-types.api.store');

    Route::get('/student-types/{id}', [StudentTypeController::class, 'show'])
        ->name('student-types.api.show');

    Route::put('/student-types/{id}', [StudentTypeController::class, 'update'])
        ->name('student-types.api.update');

    Route::delete('/student-types/{id}', [StudentTypeController::class, 'destroy'])
        ->name('student-types.api.destroy');

});