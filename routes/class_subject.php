<?php

use App\Http\Controllers\ClassSubjectController;
use Illuminate\Support\Facades\Route;

Route::resource('class-subjects', ClassSubjectController::class)
    ->only(['index', 'create', 'edit'])
    ->parameters([
        'class-subjects' => 'id',
    ]);

Route::prefix('api')->group(function () {
    Route::get('/class-subjects', [ClassSubjectController::class, 'apiIndex']);
    Route::get('/class-subjects/{id}', [ClassSubjectController::class, 'apiShow']);
    Route::post('/class-subjects', [ClassSubjectController::class, 'apiStore']);
    Route::put('/class-subjects/{id}', [ClassSubjectController::class, 'apiUpdate']);
    Route::delete('/class-subjects/{id}', [ClassSubjectController::class, 'apiDestroy']);
});
