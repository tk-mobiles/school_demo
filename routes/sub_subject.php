<?php

use App\Http\Controllers\SubSubjectController;
use Illuminate\Support\Facades\Route;

// WEB PAGES
Route::resource('sub-subjects', SubSubjectController::class)
    ->only(['index', 'create', 'edit'])
    ->parameters([
        'sub-subjects' => 'id',
    ]);

// API
Route::prefix('api')->group(function () {

    Route::get('/sub-subjects', [
        SubSubjectController::class,
        'apiIndex',
    ]);

    Route::get('/sub-subjects/{id}', [
        SubSubjectController::class,
        'apiShow',
    ]);

    Route::post('/sub-subjects', [
        SubSubjectController::class,
        'apiStore',
    ]);

    Route::put('/sub-subjects/{id}', [
        SubSubjectController::class,
        'apiUpdate',
    ]);

    Route::delete('/sub-subjects/{id}', [
        SubSubjectController::class,
        'apiDestroy',
    ]);

});
