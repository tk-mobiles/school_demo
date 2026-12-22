<?php

use App\Http\Controllers\ScoreController;
use Illuminate\Support\Facades\Route;

Route::resource('scores', ScoreController::class)
    ->only(['index', 'create', 'edit'])
    ->parameters(['scores' => 'id']);

Route::prefix('api')->name('api.')->group(function () {
    Route::get('/scores/options', [ScoreController::class, 'apiOptions'])
        ->name('scores.options');

    Route::get('/scores/students', [ScoreController::class, 'apiStudents'])
        ->name('scores.students');

    Route::get('/scores', [ScoreController::class, 'apiIndex'])
        ->name('scores.index');

    Route::post('/scores/save', [ScoreController::class, 'apiStore'])
        ->name('scores.save');

    Route::get('/scores/{id}', [ScoreController::class, 'apiShow'])
        ->name('scores.show');

    Route::put('/scores/{id}', [ScoreController::class, 'apiUpdate'])
        ->name('scores.update');

    Route::delete('/scores/{id}', [ScoreController::class, 'apiDestroy'])
        ->name('scores.destroy');
});
