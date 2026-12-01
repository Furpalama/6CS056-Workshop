<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;

// Welcome page
Route::get('/', function () {
    return view('welcome');
});

Route::resource('students', StudentController::class)->parameters([
    'students' => 'student',
]);

Route::resource('courses', CourseController::class);