<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\Auth\ResetPasswordController;
use App\Http\Controllers\Api\CourseController;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);

    // Student Routes
    Route::prefix('student')->middleware('student')->group(function () {
        Route::get('courses', [CourseController::class, 'coursForStudent']);
        Route::get('courses/{course}', [CourseController::class, 'courDetailForStudent']);
    });

    // Teacher Routes
    Route::prefix('teacher')->middleware('teacher')->group(function () {
        Route::get('my-courses', [CourseController::class, 'coursForTeacher']);
        Route::get('courses/{course}', [CourseController::class, 'courDetailForTeacher']);

        Route::post('courses', [CourseController::class, 'store']);
        Route::put('courses/{course}', [CourseController::class, 'update']);
        Route::delete('courses/{course}', [CourseController::class, 'destroy']);
    });
});
Route::post('/password/forgot', [ForgotPasswordController::class, 'sendResetLinkEmail']);
Route::post('/password/reset', [ResetPasswordController::class, 'reset']);

