<?php

use App\Http\Controllers\Api\AuthController;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\Auth\ResetPasswordController;


Route::get('/test', function () {
    return ['message' => 'API is working!'];
});

// Route::get('/test-mail', function () {
//     Mail::raw('This is a test email from Laravel + Mailtrap', function ($message) {
//         $message->to('test@example.com')
//             ->subject('Test Email');
//     });

//     return 'Email sent!';
// });

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:api')->group(function () {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
    Route::post('refresh', [AuthController::class, 'refresh']);
});
Route::post('/password/forgot', [ForgotPasswordController::class, 'sendResetLinkEmail']);
Route::post('/password/reset', [ResetPasswordController::class, 'reset']);

