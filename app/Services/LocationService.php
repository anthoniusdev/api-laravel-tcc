<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class LocationService
{
    private $url = "https://nominatim.openstreetmap.org";

    public function getAddressFromLatLng($lat, $lng)
    {
        $url = "{$this->url}/reverse";
        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'User-Agent' => 'MeuAppLaravel/1.0'
        ])->get($url, [
            'lat' => $lat,
            'lon' => $lng,
            'format' => 'json'
        ]);
        if ($response->successful()) {
            $json = $response->json();
            return [
                'display_name' => $json['display_name'] ?? null,
                'city' => $json['address']['city'] ?? null,
                'state' => $json['address']['state'] ?? null,
                'country' => $json['address']['country'] ?? null,
                'neighborhood' => $json['address']['neighbourhood'] ?? null,
                'suburb' => $json['address']['suburb'] ?? null,
                'cep' => $json['address']['postcode'] ?? null
            ];
        }
        throw new \Exception('Error fetching address from coordinates: ' . $response->body());
    }

    public function getLatLngFromCep(string $cep)
    {
        $url = "{$this->url}/search";
        $response = Http::withHeaders([
            'Accept' => 'application/json',
            'User-Agent' => 'MeuAppLaravel/1.0'
        ])->get($url, [
            'q' => $cep,
            'format' => 'json'
        ]);
        if ($response->successful()) {
            $json = $response->json();
            if (count($json) > 0) {
                return [
                    'latitude' => $json[0]['lat'] ?? null,
                    'longitude' => $json[0]['lon'] ?? null,
                    'display_name' => $json[0]['display_name'] ?? null,
                    'city' => $json[0]['address']['city'] ?? null,
                    'state' => $json[0]['address']['state'] ?? null,
                    'country' => $json[0]['address']['country'] ?? null,
                    'neighborhood' => $json[0]['address']['neighbourhood'] ?? null,
                    'suburb' => $json[0]['address']['suburb'] ?? null
                ];
            }
            throw new \Exception('No results found for the provided CEP');
        }
        throw new \Exception('Error fetching coordinates from CEP: ' . $response->body());
    }
}
