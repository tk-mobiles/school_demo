<?php
use App\Http\Controllers\StudentStayController;
use Illuminate\Support\Facades\Route;

// =====================
// STUDENT STAY WEB ROUTES
// =====================
Route::resource('student-stays', StudentStayController::class);

// =====================
// STUDENT STAY API ROUTES
// =====================
Route::prefix('api')->group(function () {

    Route::get('/student-stays', [StudentStayController::class, 'apiIndex'])
        ->name('student-stays.api.index');

    Route::post('/student-stays', [StudentStayController::class, 'store'])
        ->name('student-stays.api.store');

    Route::get('/student-stays/{id}', [StudentStayController::class, 'show'])
        ->name('student-stays.api.show');

    Route::put('/student-stays/{id}', [StudentStayController::class, 'update'])
        ->name('student-stays.api.update');

    Route::delete('/student-stays/{id}', [StudentStayController::class, 'destroy'])
        ->name('student-stays.api.destroy');

});