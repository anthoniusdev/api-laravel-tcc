<?php

namespace App\Http\Controllers;

use App\Http\Requests\GetVerifyCreationClinicRequest;
use App\Models\Clinic;
use App\Http\Controllers\Controller;
use App\Services\ClinicService;
use Illuminate\Http\Request;

class ClinicController extends Controller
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
    public function store(Request $request)
    {

    }

    /**
     * Display the specified resource.
     */
    public function show(Clinic $clinic)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Clinic $clinic)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Clinic $clinic)
    {
        //
    }

    public function verifyCreation(GetVerifyCreationClinicRequest $request, ClinicService $service)
    {
        try {
            if ($service->isPossibleCreate($request->validated())) {
                return response()->json([
                    'message' => 'É possível criar a clínica com os dados fornecidos.'
                ]);
            }
        } catch (\Exception  $exception) {
            return response()->json([
                'message' => $exception->getMessage()
            ], 500);
        }
    }
}
