<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommunityInviteRequest;
use App\Models\Community;
use App\Models\CommunityInvite;
use App\Models\CommunityInvites;
use App\Http\Controllers\Controller;
use App\Models\Guardian;
use App\Services\CommunityInviteService;
use Illuminate\Http\Request;

class CommunityInviteController extends Controller
{

    public function myInvites(CommunityInviteService $communityInviteService)
    {
        try {
            $myInvites = $communityInviteService->myInvites();
            return response()->json([
                'message' => 'Convites listados!',
                'data' => $myInvites
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao aceitar convite',
                'error' => $exception->getMessage()
            ], 500);
        }
    }

    public function accept(CommunityInvite $invite, CommunityInviteService $communityInviteService)
    {
//        return response()->json([
//            'message' => 'Convites aceitados!',
//            'data' => $invite
//        ]);
        try {
            $communityInviteService->accept($invite);
            return response()->json([
                'message' => 'Convite aceito com sucesso!'
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao aceitar convite',
                'error' => $exception->getMessage()
            ], 500);
        }
    }

    public function reject(CommunityInvite $invite, CommunityInviteService $communityInviteService)
    {
        try {
            $communityInviteService->reject($invite);
            return response()->json([
                'message' => 'Convite rejeitado com sucesso!'
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao rejeitar convite',
                'error' => $exception->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Community $community, Guardian $guardian, CommunityInviteService $communityInviteService)
    {
        try {
            $communityInviteService->invite(communityId: $community->id, inviteeId: $guardian->id);
            return response()->json([
                'message' => 'Convite enviado com sucesso!'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao criar convite',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(CommunityInvite $communityInvites)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CommunityInvite $communityInvites)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CommunityInvite $communityInvites)
    {
        //
    }
}
