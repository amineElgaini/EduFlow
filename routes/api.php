<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\Auth\ResetPasswordController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);

    // Student Routes
    Route::middleware('student')->group(function () {
        Route::get('courses', [\App\Http\Controllers\Api\CourseController::class, 'coursForStudent']);
        Route::get('courses/{course}', [\App\Http\Controllers\Api\CourseController::class, 'courDetailForStudent']);
    });

    // Teacher Routes
    Route::middleware('teacher')->group(function () {
        Route::get('my-courses', [\App\Http\Controllers\Api\CourseController::class, 'coursForTeacher']);
        Route::post('courses', [\App\Http\Controllers\Api\CourseController::class, 'store']);
        Route::get('courses/{course}', [\App\Http\Controllers\Api\CourseController::class, 'courDetailForTeacher']);
        Route::put('courses/{course}', [\App\Http\Controllers\Api\CourseController::class, 'update']);
        Route::delete('courses/{course}', [\App\Http\Controllers\Api\CourseController::class, 'destroy']);
    });
});
Route::post('/password/forgot', [ForgotPasswordController::class, 'sendResetLinkEmail']);
Route::post('/password/reset', [ResetPasswordController::class, 'reset']);

