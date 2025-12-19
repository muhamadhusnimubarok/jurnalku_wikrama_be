<?php

use App\Http\Controllers\Api\CertificateController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\PortfolioController;
use App\Http\Controllers\Api\SocialLinkController;
use App\Http\Controllers\Api\StudentController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::prefix('students')->group(function () {

    Route::get('{student}/profile', [StudentController::class, 'getProfile']);
    Route::put('{student}/profile', [StudentController::class, 'updateProfile']);
    Route::put('{student}/change-password', [StudentController::class, 'changePassword']);

    Route::apiResource('{student}/portfolios', PortfolioController::class);

    Route::apiResource('{student}/certificates', CertificateController::class);

    Route::get('{student}/documents/type/{type}', [DocumentController::class, 'getByType']);
    Route::apiResource('{student}/documents', DocumentController::class);

    Route::apiResource('{student}/social-links', SocialLinkController::class);
}); 