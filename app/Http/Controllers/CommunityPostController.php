<?php

namespace App\Http\Controllers;

use App\Http\Requests\ShowCommunityPostRequest;
use App\Http\Requests\StoreCommunityPostRequest;
use App\Models\Community;
use App\Models\CommunityPost;
use App\Http\Controllers\Controller;
use App\Services\CommunityPostService;
use App\Services\CommunityService;
use Illuminate\Http\Request;

class CommunityPostController extends Controller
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
    public function store(StoreCommunityPostRequest $request, Community $community, CommunityPostService $service)
    {
        try {
            if ($service->store(data: $request->validated(), communityId: $community->id)) {
                return response()->json([
                    'message' => 'Postagem criada com sucesso!'
                ], 201);
            } else {
                return response()->json([
                    'message' => 'Erro ao criar postagem'
                ], 500);
            }
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao criar postagem',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Community $community, CommunityService $service, ShowCommunityPostRequest $request)
    {
        try {
            $posts = $service->getCommunityConversation($community, $request);
            return response()->json([
                'message' => 'Postagens encontradas',
                'data' => $posts
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao buscar postagens',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, CommunityPost $communityPost)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(CommunityPost $communityPost)
    {
        //
    }
}
