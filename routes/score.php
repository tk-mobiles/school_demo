<?php

use App\Http\Controllers\ScoreController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Score Web Routes
|--------------------------------------------------------------------------
*/

Route::resource('scores', ScoreController::class);

/*
|--------------------------------------------------------------------------
| Score API Routes
|--------------------------------------------------------------------------
*/

Route::prefix('api')->group(function () {

    // =========================
    // SCORE LIST
    // =========================
    Route::get('/scores', [ScoreController::class, 'index']);

    // =========================
    // SINGLE SCORE CRUD
    // =========================
    Route::post('/scores', [ScoreController::class, 'store']);

    Route::get('/scores/{id}', [ScoreController::class, 'show']);

    Route::put('/scores/{id}', [ScoreController::class, 'update']);

    Route::delete('/scores/{id}', [ScoreController::class, 'destroy']);

    // =========================
    // CLASS TYPE / SUBJECTS
    // =========================
    Route::get('/score-subjects/{classTypeId}', [
        ScoreController::class,
        'getSubjects',
    ]);

    // =========================
    // CLASS LEVELS
    // =========================
    Route::get('/score-class-levels/{classTypeId}', [
        ScoreController::class,
        'getClassLevels',
    ]);

    // =========================
    // SCHOOL CLASSES
    // =========================
    Route::get('/score-school-classes', [
        ScoreController::class,
        'getSchoolClasses',
    ]);

    // =========================
    // ROOMS
    // =========================
    Route::get('/score-rooms', [
        ScoreController::class,
        'getRooms',
    ]);

    // =========================
    // STUDENTS
    // =========================
    Route::get('/score-students', [
        ScoreController::class,
        'getStudents',
    ]);

    // =========================
    // SCORE SHEET
    // =========================
    Route::get('/score-sheet', [
        ScoreController::class,
        'getScoreSheet',
    ]);

    // =========================
    // BULK SAVE ALL SUBJECT SCORES
    // =========================
    Route::post('/scores/bulk-store', [
        ScoreController::class,
        'bulkStore',
    ]);

});
