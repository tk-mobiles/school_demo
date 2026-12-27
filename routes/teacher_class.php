
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TeacherClassController;
use App\Http\Controllers\Api\TeacherClassController as ApiTeacherClassController;

// ==========================================
// TEACHER CLASS WEB ROUTES
// ==========================================

Route::middleware('auth')->group(function () {

    Route::get('/teacher-class', [
        TeacherClassController::class,
        'index'
    ])->name('teacherclass.index');

    Route::get('/teacher-class/bulk', [
        TeacherClassController::class,
        'bulkCreate'
    ])->name('teacherclass.bulkCreate');

    Route::post('/teacher-class/bulk', [
        TeacherClassController::class,
        'bulkStore'
    ])->name('teacherclass.bulkStore');

    Route::get('/teacher-class/{id}/edit', [
        TeacherClassController::class,
        'edit'
    ])->name('teacherclass.edit');

});

// ==========================================
// TEACHER CLASS AJAX API ROUTES
// ==========================================

Route::prefix('api')->middleware('auth')->group(function () {

    // GET ALL
    Route::get('/teacher-class', [
        ApiTeacherClassController::class,
        'apiIndex'
    ]);

    // GET ONE
    Route::get('/teacher-class/{id}', [
        ApiTeacherClassController::class,
        'apiShow'
    ]);

    // CREATE
    Route::post('/teacher-class', [
        ApiTeacherClassController::class,
        'store'
    ]);

    // BULK ASSIGN
    Route::post('/teacher-class/bulk', [
        TeacherClassController::class,
        'bulkStore'
    ]);

    // UPDATE
    Route::put('/teacher-class/{id}', [
        ApiTeacherClassController::class,
        'update'
    ]);

    // DELETE
    Route::delete('/teacher-class/{id}', [
        ApiTeacherClassController::class,
        'destroy'
    ]);

});
