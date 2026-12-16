<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Auth\MobileAuthController;
use App\Http\Controllers\Api\SkillProfileController;
use App\Http\Controllers\Api\PekerjaanController;
use App\Http\Controllers\Api\LamaranController;
use App\Http\Controllers\Api\LaporanController;

Route::get('/test', function () {
    return response()->json([
        'message' => 'Laravel API berhasil',
    ]);
});

Route::prefix('mobile')->group(function () {
    Route::get('/captcha', [MobileAuthController::class, 'generateCaptcha']);
    Route::post('/verify-captcha', [MobileAuthController::class, 'verifyCaptchaEndpoint']);
    Route::post('/register', [MobileAuthController::class, 'register']);

    Route::post('/complete-registration', [MobileAuthController::class, 'completeRegistration']);

    Route::post('/login', [MobileAuthController::class, 'login']);
    Route::post('/google-login', [MobileAuthController::class, 'googleLogin']);

    Route::middleware('auth:sanctum')->group(function () {
        Route::get('/me', [MobileAuthController::class, 'me']);
        Route::post('/logout', [MobileAuthController::class, 'logout']);

        Route::get('/skill-profile', [SkillProfileController::class, 'show']);
        Route::post('/skill-profile', [SkillProfileController::class, 'store']);

        Route::get('/riwayat-lamaran', [LamaranController::class, 'index']);
        Route::post('/pekerjaan/{id}/lamar', [LamaranController::class, 'store']);
        Route::get('/laporan', [LaporanController::class, 'index']);
        Route::post('/laporan', [LaporanController::class, 'store']);

        Route::put('/profile', [MobileAuthController::class, 'updateProfile']);
        Route::post('/profile/photo', [MobileAuthController::class, 'updatePhoto']);
        Route::get('/ktp', [MobileAuthController::class, 'ktpStatus']);
        Route::post('/ktp', [MobileAuthController::class, 'uploadKtp']);
        Route::put('/change-password', [MobileAuthController::class, 'changePassword']);
    });

    Route::get('/pekerjaan', [PekerjaanController::class, 'index']);
    Route::get('/pekerjaan/{id}', [PekerjaanController::class, 'show']);
});
