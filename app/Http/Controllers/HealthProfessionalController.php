<?php

namespace App\Http\Controllers;

use App\Http\Requests\IndexHealthProfessionalRequest;
use App\Http\Requests\StoreHealthProfessionalRequest;
use App\Models\HealthProfessional;
use App\Http\Controllers\Controller;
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
                'message' => 'Profissionais de saúde listados com sucesso!',
                'data' => $professionals
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Erro ao listar profissionais de saúde',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreHealthProfessionalRequest $request, HealthProfessionalService $service)
    {
        try {
            $healthProfessional = $service->createHealthProfessional($request->validated());
            if (!$healthProfessional) {
                throw new \Exception('Health Professional creation failed');
            }
            return response()->json([
                'message' => 'Profissional de saúde criado com sucesso!',
                'data' => $healthProfessional
            ], 201);
        } catch (\Exception $exception) {
            return response()->json([
                'message' => 'Erro ao criar profissional de saúde',
                'error' => $exception->getMessage()
            ], 500);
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
