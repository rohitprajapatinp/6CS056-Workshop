
<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\CourseController;
use Illuminate\Support\Facades\Route;

// Public home page
Route::get('/', function () {
    return view('welcome');
});

// Guest routes (only accessible when logged out)
Route::middleware('guest')->group(function () {

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

});

// Authenticated routes (only accessible when logged in)
Route::middleware('auth')->group(function () {

    Route::get('/students/data', [StudentController::class, 'data'])
        ->name('students.data');

    Route::resource('students', StudentController::class);

    Route::get('courses/search', [CourseController::class, 'search'])
        ->name('courses.search');

    Route::resource('courses', CourseController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

});
