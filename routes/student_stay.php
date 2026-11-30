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

    Route::get('/student-stays', [StudentStayController::class, 'apiIndex']);

    Route::post('/student-stays', [StudentStayController::class, 'store']);

    Route::get('/student-stays/{id}', [StudentStayController::class, 'show']);

    Route::put('/student-stays/{id}', [StudentStayController::class, 'update']);

    Route::delete('/student-stays/{id}', [StudentStayController::class, 'destroy']);

});