<?php

namespace App\Services;

use App\Models\Clinic;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class ClinicService
{
    public function createClinic(array $data)
    {
        $validatedData = $this->isPossibleCreate($data);

        return DB::transaction(function () use ($validatedData) {
            $clinic = Clinic::create($validatedData);

            if (!$clinic) {
                throw new \Exception('Clinic creation failed');
            }

            return $clinic;
        });
    }

    public function getNearbyClinics($lat, $lon, $radius = 20)
    {
        $clinics = Clinic::selectRaw(
            "clinics.*,
            (
                6371 * acos(
                    cos(radians(?)) *
                    cos(radians(CAST(latitude AS DECIMAL(10,6)))) *
                    cos(radians(CAST(longitude AS DECIMAL(10,6))) - radians(?)) +
                    sin(radians(?)) *
                    sin(radians(CAST(latitude AS DECIMAL(10,6))))
                )
            ) AS distancia", [$lat, $lon, $lat])
            ->having('distancia', '<=', $radius)
            ->orderBy('distancia', 'asc')
            ->with('professionals')
            ->get();
        return $clinics->map(function ($clinic) {
            $data = $clinic->toArray();
            return [
                'data' => $data,
                'distance' => round($clinic->distancia, 3)
            ];
        });

    }

    public function isPossibleCreate(array $data): array
    {
//        TODO: Melhorar essa lógica de validação
        $validated = Validator::make($data, [
            'name' => 'required|string|max:255',
            'cep' => 'required|string|size:8',
            'number' => 'required|string|max:20',
            'neighborhood' => 'required|string|max:255',
            'city' => 'required|string|max:255',
            'state' => 'required|string',
            'phone' => 'required|string',
            'street' => 'required|string'
        ])->validate();

        $latLng = new LocationService()->getLatLngFromCep($validated['cep']);

        if (empty($latLng['latitude']) || empty($latLng['longitude'])) {
            throw new \Exception('Não foi possível localizar o endereço através do CEP fornecido.');
        }

        $validated['latitude'] = $latLng['latitude'];
        $validated['longitude'] = $latLng['longitude'];

        return $validated;
    }

}
