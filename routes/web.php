<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;


// Welcome Page
Route::get('/', function () {
    return view('welcome');
});


// Student CRUD using Resource Controller
Route::resource('students', StudentController::class);
// Course CRUD using Resource Controller
Route::resource('courses', CourseController::class);


