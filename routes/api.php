<?php


use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\http\Controllers\Api\UserController;

Route::get('/test', function () {
    return response()->json(['message' => 'API working']);
});




Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::post('/verify-otp', [AuthController::class, 'verifyOtp']);
Route::post('/forgot-password', [AuthController::class, 'forgotPassword']);
Route::post('/reset-password', [AuthController::class, 'resetPassword']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/users', [UserController::class, 'index']);

    // Create new user
    Route::post('/users', [UserController::class, 'store']);

    // Update user
    Route::put('/users/{id}', [UserController::class, 'update']);

    // Delete user (optional)
    Route::delete('/users/{id}', [UserController::class, 'destroy']);

});
