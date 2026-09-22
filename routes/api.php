<?php


use App\Http\Controllers\CommunityController;
use App\Http\Controllers\CommunityInviteController;
use App\Http\Controllers\CommunityPostController;
use App\Http\Controllers\GuardianController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\HealthProfessionalController;
use App\Http\Controllers\SearchController;
use Illuminate\Support\Facades\Route;

Route::post('guardian', [GuardianController::class, 'store']);
Route::post('auth/login', [AuthController::class, 'login']);
Route::get('clinic/verify-creation', [\App\Http\Controllers\ClinicController::class, 'verifyCreation']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/test-authenticated', function () {
        return "autenticado";
    });

    Route::get('/search', [SearchController::class, 'search']);

//    Rotas do Guardian
    Route::patch('guardian', [GuardianController::class, 'update']);

    Route::group(['prefix' => 'community'], function () {
        Route::post('/', [CommunityController::class, 'store']);
        Route::get('/my', [CommunityController::class, 'myCommunities']);
        Route::get('/top', [CommunityController::class, 'top']);
        Route::get('/{community}', [CommunityController::class, 'show']);
        Route::patch('/{community}', [CommunityController::class, 'update']);
        Route::get('/{community}/not-members', [CommunityController::class, 'notMembers']);
        Route::get('/{community}/members', [CommunityController::class, 'members']);
        Route::get('/{community}/admins', [CommunityController::class, 'admins']);
        Route::post('/{community}/join', [CommunityController::class, 'join']);
        Route::post('/{community}/leave', [CommunityController::class, 'leave']);
        Route::post('/{community}/remove/{guardian}', [CommunityController::class, 'removeMember']);
        Route::post('/{community}/promote/{guardian}', [CommunityController::class, 'promoteToAdmin']);
        Route::post('/{community}/demote/{guardian}', [CommunityController::class, 'demoteFromAdmin']);
        Route::post('/{community}/post', [CommunityPostController::class, 'store']);
        Route::get('/{community}/posts', [CommunityPostController::class, 'show']);
        Route::get('/{community}/posts', [CommunityPostController::class, 'show']);
        Route::post('/{community}/invite/{guardian}', [CommunityInviteController::class, 'store']);
    });

    Route::group(['prefix' => 'community-invite'], function () {
        Route::get('/my', [CommunityInviteController::class, 'myInvites']);
        Route::post('/{invite}/accept', [CommunityInviteController::class, 'accept']);
        Route::post('/{invite}/reject', [CommunityInviteController::class, 'reject']);
    });
//    TODO: Não precisa dessa rota me, é só passar um GET como id únido do guardian
//    Route::group(['prefix' => 'guardian'], function () {
//        Route::get('/me', [GuardianController::class, 'me']);
//    });
    Route::group(['prefix' => 'message-private'], function () {
        Route::get('/conversations', [\App\Http\Controllers\MessagePrivateController::class, 'getConversations']);
        Route::get('/conversation/{participantId}', [\App\Http\Controllers\MessagePrivateController::class, 'getConversationWith']);
        Route::post('/conversation/{participantId}/mark-read', [\App\Http\Controllers\MessagePrivateController::class, 'markConversationAsRead']);
        Route::post('/', [\App\Http\Controllers\MessagePrivateController::class, 'store']);
        Route::get('/new', [\App\Http\Controllers\MessagePrivateController::class, 'getNewMessages']);
        Route::get('/unread', [\App\Http\Controllers\MessagePrivateController::class, 'getUnreadMessages']);
    });
    Route::group(['prefix' => 'health-professional'], function () {
        Route::get('/search', [HealthProfessionalController::class, 'search']);
        Route::get('/me', [HealthProfessionalController::class, 'me']);
        Route::get('/', [HealthProfessionalController::class, 'index']);
    });
    Route::group(['prefix' => 'guardian'], function () {
        Route::get('/top', [GuardianController::class, 'top']);
        Route::get('/{guardian}', [GuardianController::class, 'show']);
        Route::post('/{guardian}/follow', [GuardianController::class, 'follow']);
        Route::post('/{guardian}/unfollow', [GuardianController::class, 'unfollow']);
        Route::post('/{guardian}/remove-follower', [GuardianController::class, 'removeFollower']);
    });
});
Route::post('/health-professional', [HealthProfessionalController::class, 'store']);
