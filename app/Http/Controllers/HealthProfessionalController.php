<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexHealthProfessionalRequest;
use App\Http\Requests\SearchHealthProfessionalRequest;
use App\Http\Requests\StoreHealthProfessionalRequest;
use App\Models\HealthProfessional;
use App\Services\HealthProfessionalService;
use Illuminate\Http\Request;

class HealthProfessionalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(IndexHealthProfessionalRequest $request)
    {
        try {
            $professionals = (new HealthProfessionalService())->nearbyHealthProfessionals($request->validated());

            return response()->json([
                'message' => 'Profissionais de saude listados com sucesso!',
                'data' => $professionals
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao listar profissionais de saude',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function search(SearchHealthProfessionalRequest $request, HealthProfessionalService $service)
    {
        try {
            $professionals = $service->searchHealthProfessionals($request->validated()['query']);

            return response()->json([
                'message' => 'Busca de profissionais realizada com sucesso!',
                'count' => $professionals->count(),
                'data' => $professionals,
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao buscar profissionais',
                'error' => $exception->getMessage(),
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreHealthProfessionalRequest $request, HealthProfessionalService $service)
    {
        try {
            $healthProfessional = $service->createHealthProfessional(
                $request->validated(),
                $request->file('photo_profile')
            );

            if (!$healthProfessional) {
                throw new \Exception('Health Professional creation failed');
            }

            return response()->json([
                'message' => 'Profissional de saude criado com sucesso!',
                'data' => $healthProfessional
            ], 201);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao criar profissional de saude',
                'error' => $exception->getMessage()
            ], 500);
        }
    }

    public function me(HealthProfessionalService $service)
    {
        try {
            return response()->json([
                'message' => 'Profissional de saude encontrado com sucesso!',
                'data' => $service->getAuthenticatedHealthProfessional()
            ], 200);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao buscar profissional de saude',
                'error' => $exception->getMessage()
            ], 404);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(HealthProfessional $healthProfessional)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, HealthProfessional $healthProfessional)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(HealthProfessional $healthProfessional)
    {
        //
    }
}
