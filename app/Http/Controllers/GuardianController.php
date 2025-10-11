<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreGuardianRequest;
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
            $guardian = $service->createGuardian($request->validated());
            return response()->json([
                'message' => 'Guardian created successfully',
                'data' => $guardian
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => 'Error creating guardian',
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Guardian $guardian)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Guardian $guardian)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Guardian $guardian)
    {
        //
    }
}
