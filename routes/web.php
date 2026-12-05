
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\AuthController;


// Welcome Page
Route::get('/', function () {
    return view('welcome');
});


// Guest Routes (Login and Register)
Route::middleware('guest')->group(function () {

    // Login Routes
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    // Register Routes
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);

});


// Authenticated Routes
Route::middleware('auth')->group(function () {

    // Logout Route (POST)
    Route::post('/logout', [AuthController::class, 'logout']);

    // Student CRUD
    Route::resource('students', StudentController::class);

    // Course CRUD
    Route::resource('courses', CourseController::class);

});
