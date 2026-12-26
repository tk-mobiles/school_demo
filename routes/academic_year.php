<?php

use App\Http\Controllers\AcademicYearController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| ACADEMIC YEAR WEB ROUTES
|--------------------------------------------------------------------------
*/

Route::resource('academic-years', AcademicYearController::class);

/*
|--------------------------------------------------------------------------
| ACADEMIC YEAR API ROUTES
|--------------------------------------------------------------------------
*/

Route::prefix('api')->group(function () {

    // Get all academic years
    Route::get('/academic-years', [AcademicYearController::class, 'apiIndex']);

    // Get academic year by ID
    Route::get('/academic-years/{id}', [AcademicYearController::class, 'show']);

    // Create academic year
    Route::post('/academic-years', [AcademicYearController::class, 'store']);

    // Update academic year
    Route::put('/academic-years/{id}', [AcademicYearController::class, 'update']);

    // Delete academic year
    Route::delete('/academic-years/{id}', [AcademicYearController::class, 'destroy']);

});
