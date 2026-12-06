<?php

use App\Http\Controllers\FeeController;
use Illuminate\Support\Facades\Route;

// =====================
// FEE WEB ROUTES
// =====================
Route::resource('fees', FeeController::class);

// =====================
// FEE API ROUTES
// =====================
Route::prefix('api')->group(function () {

    Route::get('/fees', [FeeController::class, 'apiIndex']);

    Route::post('/fees', [FeeController::class, 'store']);

    Route::get('/fees/{id}', [FeeController::class, 'apiShow']);

    Route::put('/fees/{id}', [FeeController::class, 'update']);

    Route::delete('/fees/{id}', [FeeController::class, 'destroy']);

});
