<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetMyComunitiesRequest;
use App\Http\Requests\GetNotMembersCommunityRequest;
use App\Http\Requests\GetTopCommunitiesRequest;
use App\Http\Requests\StoreCommunityRequest;
use App\Http\Requests\UpdateCommunityRequest;
use App\Models\Community;
use App\Models\CommunityGuardian;
use App\Models\Guardian;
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
            $data = $request->validated();
            $photoProfile = $request->file('image');
            $community = $service->createCommunity($data, $photoProfile);
            if (!$community) {
                throw new \Exception('Community creation failed');
            }
            return response()->json([
                'message' => 'Comunidade criada com sucesso!',
                'data' => $community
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
    public function show(Community $community, CommunityService $service)
    {
        try {
            $communityResponse = $service->getCommunityDetails($community);
            if (!$communityResponse) {
                throw new \Exception('Failed to fetch community details');
            }
            return response()->json([
                'message' => 'Comunidade encontrada com sucesso!',
                'data' => $communityResponse
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao buscar comunidade',
                'error' => $exception->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateCommunityRequest $request, Community $community)
    {
        try {
            $data = $request->validated();
            $photoProfile = $request->file('image');
            $communityUpdated = new CommunityService()->updateCommunity($community, $request->validated());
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
            $communityMembers = $community->members()->with('guardian')->select('guardian_id', 'role')->with('guardian.user');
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

    public function removeMember(Community $community, CommunityService $service, Guardian $guardian)
    {
        try {
            $response = $service->removeMember(community: $community, guardian: $guardian);
            if ($response['code'] ?? null === 403) {
                return response()->json([
                    'message' => $response['message'],
                ], $response['code']);
            }
            if (!$response['success']) {
                throw new \Exception($response['message']);
            }
            return response()->json([
                'message' => 'Membro removido da comunidade com sucesso!'
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao remover membro da comunidade',
                'error' => $exception->getMessage()
            ], 500);
        }
    }

    public function promoteToAdmin(Community $community, CommunityService $service, Guardian $guardian)
    {
        try {
            $service->promoteToAdmin($community, $guardian);
            return response()->json([
                'message' => 'Membro promovido a administrador com sucesso!'
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => $exception->getMessage()
            ], $exception->getCode() ?: 500);
        }
    }

    public function demoteFromAdmin(Community $community, CommunityService $service, Guardian $guardian)
    {
        try {
            $service->demoteFromAdmin($community, $guardian);
            return response()->json([
                'message' => 'Administrador rebaixado a membro com sucesso!'
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => $exception->getMessage()
            ], $exception->getCode() ?: 500);
        }
    }

    public function myCommunities(GetMyComunitiesRequest $request, CommunityService $service)
    {
        try {
            $communities = $service->getMyCommunities($request->validated());
            return response()->json([
                'message' => 'Comunidades do usuário encontradas com sucesso!',
                'data' => $communities

            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao buscar comunidades do usuário',
                'error' => $exception->getMessage()
            ], 500);
        }
    }

    public function notMembers(Community $community, GetNotMembersCommunityRequest $request, CommunityService $service)
    {
        try {
            $notMembers = $service->getNotMembersCommunity($community);
            return response()->json([
                'message' => 'Membros que não estão na comunidade encontrados com sucesso!',
                'data' => $notMembers
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao buscar membros que não estão na comunidade',
                'error' => $exception->getMessage()
            ], 500);
        }
    }

    public function top(GetTopCommunitiesRequest $request, CommunityService $service)
    {
        try {
            $topCommunities = $service->getTopCommunities($request->validated());
            return response()->json([
                'message' => 'Comunidades mais ativas encontradas!',
                'data' => $topCommunities
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao buscar comunidades mais ativas',
                'error' => $exception->getMessage()
            ], 500);
        }
    }
}
