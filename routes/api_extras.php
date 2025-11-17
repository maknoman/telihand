<?php

use App\Http\Controllers\Admin\UserStorageController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\UserProfileController;
use App\Http\Controllers\ShareableLinkPasswordController;
use App\Http\Controllers\ShareableLinksController;
use Illuminate\Support\Facades\Route;

Route::group(['prefix' => 'v1'], function () {
    // Public
    Route::group(['middleware' => []], function () {
        Route::post('auth/register', [AuthController::class, 'register']);
        Route::post('auth/login', [AuthController::class, 'login']);
        Route::post('auth/forgot-password', [AuthController::class, 'forgotPassword']);
        Route::post('auth/reset-password', [AuthController::class, 'resetPassword']);

        // public shareable links
        Route::get('shareable-links/{hash}', [ShareableLinksController::class, 'show']);
        Route::post('shareable-links/{linkHash}/check-password', [ShareableLinkPasswordController::class, 'check']);
    });

    // Protected
    Route::group(['middleware' => ['auth:sanctum', 'verified', 'verifyApiAccess']], function () {
        // Auth & User
        Route::get('auth/user', [AuthController::class, 'user']);
        Route::post('auth/logout', [AuthController::class, 'logout']);
        Route::put('auth/change-password', [AuthController::class, 'changePassword']);
        Route::post('auth/verify-email', [AuthController::class, 'verifyEmail']);

        // User profile
        Route::get('user/profile', [UserProfileController::class, 'show']);
        Route::put('user/profile', [UserProfileController::class, 'update']);
        Route::post('user/avatar', [UserProfileController::class, 'updateAvatar']);
        Route::delete('user/avatar', [UserProfileController::class, 'deleteAvatar']);

        // Admin: storage limit per user
        Route::group(['middleware' => ['isAdmin']], function () {
            Route::put('admin/users/{user}/storage', [UserStorageController::class, 'update']);
        });
    });
});
