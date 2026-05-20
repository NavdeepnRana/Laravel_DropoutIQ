<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Web\AuthPageController;
use App\Http\Controllers\Web\AdminPageController;
use App\Http\Controllers\Web\TeacherPageController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', fn() => view('welcome'));
Route::get('/login', [AuthPageController::class, 'login']);
Route::get('/register', [AuthPageController::class, 'register']);

Route::prefix('admin')->group(function () {
    Route::get('/dashboard', [AdminPageController::class, 'dashboard']);
    Route::get('/students', [AdminPageController::class, 'students']);
    Route::get('/schools', [AdminPageController::class, 'schools']);
    Route::get('/areas', [AdminPageController::class, 'areas']);
    Route::get('/reports', [AdminPageController::class, 'reports']);
    Route::get('/audit-logs', [AdminPageController::class, 'auditLogs']);
});

Route::prefix('teacher')->group(function () {
    Route::get('/dashboard', [TeacherPageController::class, 'dashboard']);
    Route::get('/students', [TeacherPageController::class, 'students']);
    Route::get('/students/new', [TeacherPageController::class, 'addStudent']);
    Route::get('/attendance', [TeacherPageController::class, 'attendance']);
});
