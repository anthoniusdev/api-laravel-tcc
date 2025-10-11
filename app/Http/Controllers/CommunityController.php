<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCommunityRequest;
use App\Http\Requests\UpdateCommunityRequest;
use App\Models\Community;
use App\Services\CommunityService;
use Illuminate\Http\Request;

class CommunityController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreCommunityRequest $request, CommunityService $service)
    {
        try {
            $communiy = $service->createCommunity($request->validated());
            if (!$communiy) {
                throw new \Exception('Community creation failed');
            }
            return response()->json([
                'message' => 'Comunidade criada com sucesso!',
                'data' => $communiy
            ], 201);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao criar comunidade',
                'error' => $exception->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Community $community)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCommunityRequest $request, Community $community)
    {
        try {
            $communityUpdated = (new CommunityService())->updateCommunity($community, $request->validated());
            if (!$communityUpdated) {
                throw new \Exception('Community update failed');
            }
            return response()->json([
                'message' => 'Comunidade atualizada com sucesso!',
                'data' => $communityUpdated
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao atualizar comunidade',
                'error' => $exception->getMessage()
            ], 500);
        }
    }


    public function members(Community $community)
    {
        try {
            $communityMembers = $community->members();
            if ($communityMembers->count() > 0) {
                $message = "Membros da comunidade encontrados com sucesso!";
            }
            return response()->json([
                'message' => $message ?? 'Nenhum membro encontrado nesta comunidade.',
                'data' => $communityMembers->get()
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao buscar membros da comunidade',
                'error' => $exception->getMessage()
            ], 500);
        }
    }

    public function join(Community $community, CommunityService $service)
    {
        try {
            $communityGuardian = $service->joinCommunity([
                'community_id' => $community->id
            ]);
            if (!$communityGuardian) {
                throw new \Exception('Failed to join community');
            }
            return response()->json([
                'message' => 'Entrou na comunidade com sucesso!',
                'data' => $communityGuardian
            ], 201);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao entrar na comunidade',
                'error' => $exception->getMessage()
            ], 500);
        }
    }

    public function admins(Community $community)
    {
        try {
            return response()->json([
                'message' => "Administradores da comunidade encontrados com sucesso!",
                'data' => $community->admins()->get()
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao buscar administradores da comunidade',
                'error' => $exception->getMessage()
            ], 500);
        }
    }

    public function leave(Community $community, CommunityService $service)
    {
        try {
            if ($service->leaveCommunity($community)) {
                return response()->json([
                    'message' => 'Saiu da comunidade com sucesso!'
                ], 200);
            }
            throw new \Exception('Failed to leave community');
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao sair da comunidade',
                'error' => $exception->getMessage()
            ], 500);
        }
    }
}
