<?php


use App\Http\Controllers\CommunityController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::apiResource('guardian', GuardianController::class);
Route::post('auth/login', [AuthController::class, 'login']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/test-authenticated', function () {
        return "autenticado";
    });
    Route::apiResource('/community', CommunityController::class);
    Route::group(['prefix' => 'community'], function () {
        Route::get('/{community}/members', [CommunityController::class, 'members']);
        Route::get('/{community}/admins', [CommunityController::class, 'admins']);
        Route::post('/{community}/join', [CommunityController::class, 'join']);
        Route::post('/{community}/leave', [CommunityController::class, 'leave']);
    });
    Route::group(['prefix' => 'guardian'], function () {
        Route::get('/me', [GuardianController::class, 'me']);
    });
    Route::group(['prefix' => 'message-private'], function () {
        Route::get('/conversations', [\App\Http\Controllers\MessagePrivateController::class, 'conversations']);
        Route::get('/conversation/{guardian}', [\App\Http\Controllers\MessagePrivateController::class, 'getConversationWith']);
        Route::post('/', [\App\Http\Controllers\MessagePrivateController::class, 'store']);

    });
});
