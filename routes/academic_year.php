<?php

use App\Http\Controllers\AcademicYearController;
use Illuminate\Support\Facades\Route;

// =====================
// ACADEMIC YEAR WEB ROUTES
// =====================
Route::resource('academic-years', AcademicYearController::class);


// =====================
// ACADEMIC YEAR API ROUTES
// =====================
Route::prefix('api')->group(function () {

    Route::get('/academic-years', [AcademicYearController::class, 'apiIndex']);

    Route::post('/academic-years', [AcademicYearController::class, 'store']);

    Route::get('/academic-years/{id}', [AcademicYearController::class, 'show']);

    Route::put('/academic-years/{id}', [AcademicYearController::class, 'update']);

    Route::delete('/academic-years/{id}', [AcademicYearController::class, 'destroy']);

});