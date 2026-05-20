<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\StudentController;
use App\Http\Controllers\Api\SchoolController;
use App\Http\Controllers\Api\AreaController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\ReportController;
use App\Http\Controllers\Api\AttendanceController;
use App\Http\Controllers\Api\AuditLogController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::post('/login', [AuthController::class, 'login']);
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth:api')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    Route::get('/students', [StudentController::class, 'index']);
    Route::post('/students', [StudentController::class, 'store']);
    Route::get('/students/{id}', [StudentController::class, 'show']);
    Route::put('/students/{id}', [StudentController::class, 'update']);
    Route::delete('/students/{id}', [StudentController::class, 'destroy']);
    Route::get('/students/{id}/attendance', [StudentController::class, 'attendance']);
    Route::post('/students/{id}/send-alert', [StudentController::class, 'sendAlert']);

    Route::middleware('role.admin')->group(function () {
        Route::get('/schools', [SchoolController::class, 'index']);
        Route::get('/schools/{id}', [SchoolController::class, 'show']);
        Route::post('/schools', [SchoolController::class, 'store']);
        Route::put('/schools/{id}', [SchoolController::class, 'update']);
        Route::get('/areas', [AreaController::class, 'index']);
        Route::post('/areas', [AreaController::class, 'store']);
        Route::get('/dashboard/admin', [DashboardController::class, 'admin']);
        Route::get('/audit-logs', [AuditLogController::class, 'index']);
        
        // Admin AI Routes
        Route::post('/ai/predict-school-risk', [\App\Http\Controllers\Api\AiController::class, 'predictSchoolRisk']);
        Route::post('/ai/compare-areas', [\App\Http\Controllers\Api\AiController::class, 'compareAreas']);
    });

    Route::middleware('role.teacher')->group(function () {
        Route::post('/attendance/bulk', [AttendanceController::class, 'bulk']);
        Route::get('/attendance', [AttendanceController::class, 'index']);
        Route::get('/dashboard/teacher', [DashboardController::class, 'teacher']);
        
        // Teacher AI Routes
        Route::post('/ai/explain-student-risk', [\App\Http\Controllers\Api\AiController::class, 'explainStudentRisk']);
        Route::post('/ai/generate-parent-letter', [\App\Http\Controllers\Api\AiController::class, 'generateParentLetter']);
        Route::post('/ai/chat-assistant', [\App\Http\Controllers\Api\AiController::class, 'chatAssistant']);
        Route::post('/ai/student-scorecard', [\App\Http\Controllers\Api\AiController::class, 'studentScorecard']);
    });

    Route::get('/reports/export', [ReportController::class, 'export']);
    Route::get('/reports/summary', [ReportController::class, 'summary']);
    Route::get('/reports/at-risk', [ReportController::class, 'atRisk']);
});
