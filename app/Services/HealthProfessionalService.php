<?php

namespace App\Services;

use App\Models\Clinic;
use App\Models\HealthProfessional;
use App\Models\User;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HealthProfessionalService
{
    public function createHealthProfessional(array $data)
    {
        try {
            return DB::transaction(function () use ($data) {
                $user = (new UserService()->createUser([
                    'username' => $data['username'],
                    'email' => $data['email'],
                    'password' => bcrypt($data['password']),
                ]));

                if (!$user) {
                    throw new \Exception('User creation failed');
                }

                $clinics = $data['clinics'];
                $clinicService = new ClinicService();
                $clinicsCreated = [];

                foreach ($clinics as $clinicData) {
                    $clinic = $clinicService->createClinic($clinicData);

                    if (!$clinic) {
                        throw new \Exception('Clinic creation failed');
                    }

                    $clinicsCreated[] = $clinic;
                }

                $healthProfessional = HealthProfessional::create(
                    array_merge(
                        Arr::except($data, ['clinics', 'password']),
                        ['user_id' => $user->id]
                    )
                );

                if (!$healthProfessional) {
                    throw new \Exception('Health professional creation failed');
                }

                $healthProfessional->clinics()->attach(
                    collect($clinicsCreated)->pluck('id')->toArray()
                );

                return $healthProfessional->load('clinics');
            });
        } catch (ValidationException $e) {
            throw $e;
        } catch (\Exception $exception) {
            throw new \Exception('Error creating health professional: ' . $exception->getMessage());
        }
    }

    public function nearbyHealthProfessionals(array $data)
    {
        try {
            if (isset($data['latitude']) && isset($data['longitude'])) {
                $results = new ClinicService()->getNearbyClinics($data['latitude'], $data['longitude']);
                $professionals = collect();

                foreach ($results as $result) {
                    foreach ($result['data']['professionals'] as $professional) {
                        $professionals->push([
                            'data' => HealthProfessional::find($professional['id'])->load('clinics'),
                            'distance' => $result['distance']
                        ]);
                    }
                }
                return $professionals;
            } else {
                throw new \Exception('Latitude and longitude are required to fetch nearby health professionals');
            }
        } catch (\Exception $exception) {
            throw new \Exception('Error fetching nearby health professionals: ' . $exception->getMessage());
        }
    }
}
