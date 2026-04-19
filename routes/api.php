<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\Auth\ResetPasswordController;
use App\Http\Controllers\Api\CourseController;
use App\Http\Controllers\Api\StripeController;
use App\Http\Controllers\Api\WishlistController;


Route::post('register', [AuthController::class , 'register']);
Route::get('interests', function () {
    return response()->json(App\Models\Interest::all());
});
Route::post('login', [AuthController::class , 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('me', [AuthController::class , 'me']);
    Route::post('logout', [AuthController::class , 'logout']);
    Route::post('refresh', [AuthController::class , 'refresh']);

    Route::get('courses', [CourseController::class , 'index']);
    // Student Routes
    Route::prefix('student')->middleware('student')->group(function () {
            Route::get('courses/recommandation', [CourseController::class , 'coursForStudent']);
            Route::get('my-courses', [CourseController::class , 'myCourses']);

            Route::get('courses/{course}', [CourseController::class , 'courDetailForStudent']);
            Route::post('courses/{course}/quit', [CourseController::class , 'quitCourse']);

            // Wishlist Routes
            Route::get('wishlist', [WishlistController::class , 'index']);
            Route::post('wishlist', [WishlistController::class , 'store']);
            Route::delete('wishlist/{course}', [WishlistController::class , 'destroy']);
        }
        );

        // Teacher Routes
        Route::prefix('teacher')->middleware('teacher')->group(function () {
            Route::get('my-courses', [CourseController::class , 'coursForTeacher']);
            Route::get('courses/{course}', [CourseController::class , 'courDetailForTeacher']);
            Route::get('courses/{course}/statistics', [CourseController::class , 'courseStatistics']);

            Route::post('courses', [CourseController::class , 'store']);
            Route::put('courses/{course}', [CourseController::class , 'update']);
            Route::delete('courses/{course}', [CourseController::class , 'destroy']);
        }
        );
        Route::post('/payment-intent', [StripeController::class , 'createPaymentIntent']);
    });
Route::post('/password/forgot', [ForgotPasswordController::class , 'sendResetLinkEmail']);
Route::post('/password/reset', [ResetPasswordController::class , 'reset']);

Route::post('/stripe/webhook', [StripeController::class , 'handleWebhook']);