<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\TeacherAccountController;
use App\Http\Controllers\TeacherController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentController;
Route::middleware('guest')->group(function () {
    Route::get('/student/login',[AuthController::class,
            'studentCreate'])->name('student.login');
Route::post('/student/login',[AuthController::class,
            'studentStore'])->middleware('throttle:5,1')->name('student.login.store');
Route::get('/login', [AuthController::class,
            'create'])->name('login');
Route::post('/login', [AuthController::class,
            'store'])->middleware('throttle:5,1')->name('login.store');
Route::get('/teacher/login', [AuthController::class,
            'teacherCreate'])->name('teacher.login');
Route::post('/teacher/login', [AuthController::class,
            'teacherStore'])->middleware('throttle:5,1')->name('teacher.login.store');
});
Route::middleware('auth')->group(function () {
    Route::get('/student/dashboard',[StudentController::class,
            'dashboard'])->middleware(EnsureRole::class.':student')->name('student.dashboard');
Route::get('/', [DashboardController::class,
            'index'])->name('dashboard');
Route::post('/logout', [AuthController::class,
            'destroy'])->name('logout');
Route::get('/my-dashboard', [DashboardController::class,
            'teacher'])->middleware(EnsureRole::class.':teacher')->name('teacher.dashboard');
Route::middleware(EnsureRole::class.':admin')->group(function () {
    Route::get('/teachers/{teacher}/account', [TeacherAccountController::class,
            'edit'])->name('teachers.account.edit');
Route::put('/teachers/{teacher}/account', [TeacherAccountController::class,
            'update'])->name('teachers.account.update');
Route::resource('students',StudentController::class)->except('show');
Route::resource('teachers', TeacherController::class);
Route::resource('subjects', SubjectController::class);
});
});
Route::get('/up', fn () => response('OK',200));
