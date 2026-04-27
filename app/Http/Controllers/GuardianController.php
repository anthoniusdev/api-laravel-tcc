<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetTopGuardiansRequest;
use App\Http\Requests\StoreGuardianRequest;
use App\Http\Requests\UpdateGuardianRequest;
use App\Models\Guardian;
use App\Services\GuardianService;
use Illuminate\Http\Request;

class GuardianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return "ok";
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreGuardianRequest $request, GuardianService $service)
    {
        try {
            $data = $request->validated();
            $photoProfile = $request->file('photo_profile');
            $guardian = $service->createGuardian($request->validated(), $photoProfile);
            return response()->json([
                'message' => 'Usuário criado com sucesso!',
                'data' => $guardian
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao criar usuário!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Guardian $guardian, GuardianService $service)
    {
        try {
            return response()->json([
                'message' => 'Usuário encontrado!',
                'data' => $service->getGuardian($guardian)
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao buscar usuário!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateGuardianRequest $request, Guardian $guardian, GuardianService $service)
    {
        try {
            $updatedGuardian = $service->updateGuardian($request->validated());
            return response()->json([
                'message' => 'Usuário atualizado com sucesso!',
                'data' => $updatedGuardian
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao atualizar usuário!',
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Guardian $guardian)
    {
        //
    }

    public function follow(Guardian $guardian, GuardianService $service)
    {
        try {
            if ($service->followGuardian($guardian)) {
                return response()->json([
                    'message' => 'Seguindo usuário com sucesso!'
                ]);
            }
            throw new \Error('Erro desconhecido ao seguir usuário.');
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao seguir usuário!',
                'error' => $e->getMessage()
            ]);
        }
    }

    public function unfollow(Guardian $guardian, GuardianService $service)
    {
        try {
            if ($service->unfollowGuardian($guardian)) {
                return response()->json([
                    'message' => 'Deixou de seguir usuário com sucesso!'
                ]);
            }
            throw new \Error('Erro desconhecido ao deixar de seguir usuário.');
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao deixar de seguir usuário!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function top(GetTopGuardiansRequest $request, GuardianService $service)
    {
        try {
            $topGuardians = $service->getTopGuardians($request->validated()['limit'] ?? 4);
            return response()->json([
                'message' => 'Top usuários buscados com sucesso!',
                'data' => $topGuardians
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao buscar top usuários!',
                'error' => $e->getMessage()
            ], 500);
        }
    }

}
