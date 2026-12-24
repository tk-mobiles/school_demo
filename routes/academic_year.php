<?php

use App\Http\Controllers\AcademicYearController;
use Illuminate\Support\Facades\Route;

// =====================
// ACADEMIC YEAR WEB ROUTES
// =====================
Route::resource('academic-years', AcademicYearController::class)
    ->only(['index']);

// =====================
// ACADEMIC YEAR API ROUTES
// =====================
Route::prefix('api')->group(function () {
    Route::get('/academic-years', [AcademicYearController::class, 'apiIndex'])
        ->name('api.academic-years.index');
    Route::post('/academic-years', [AcademicYearController::class, 'store'])
        ->name('api.academic-years.store');
    Route::get('/academic-years/{id}', [AcademicYearController::class, 'show'])
        ->name('api.academic-years.show');
    Route::put('/academic-years/{id}', [AcademicYearController::class, 'update'])
        ->name('api.academic-years.update');
    Route::delete('/academic-years/{id}', [AcademicYearController::class, 'destroy'])
        ->name('api.academic-years.destroy');
});
