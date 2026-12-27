<?php

use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

Auth::routes();

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

Route::get('/category', function () {
    return view('categorys.index');
})->middleware('auth')->name('category.index');

require __DIR__.'/student.php';
require __DIR__.'/teacher.php';
require __DIR__.'/student_type.php';
require __DIR__.'/student_stay.php';
require __DIR__.'/academic_year.php';
require __DIR__.'/fee.php';
require __DIR__.'/class_level.php';
require __DIR__.'/class_type.php';
require __DIR__.'/schoolclass.php';
require __DIR__.'/student_class.php';
require __DIR__.'/room.php';
require __DIR__.'/student_room.php';
require __DIR__.'/subject.php';
require __DIR__.'/sub_subject.php';
require __DIR__.'/class_subject.php';
require __DIR__.'/score.php';
require __DIR__.'/teacher_class.php';
