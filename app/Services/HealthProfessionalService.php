<?php

namespace App\Services;

use App\Models\HealthProfessional;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class HealthProfessionalService
{
    public function createHealthProfessional(array $data, ?UploadedFile $photoProfile = null)
    {
        try {
            return DB::transaction(function () use ($data, $photoProfile) {
                $user = (new UserService()->createUser([
                    'username' => $data['username'],
                    'email' => $data['email'],
                    'password' => $data['password'],
                ]));

                if (!$user) {
                    throw new \Exception('User creation failed');
                }

                $clinics = $data['clinics'] ?? [];
                $clinicService = new ClinicService();
                $clinicsCreated = [];

                foreach ($clinics as $clinicData) {
                    $clinic = $clinicService->createClinic($clinicData);

                    if (!$clinic) {
                        throw new \Exception('Clinic creation failed');
                    }

                    $clinicsCreated[] = $clinic;
                }

                if ($photoProfile) {
                    $data['photo_profile_path'] = $photoProfile->store('health-professionals', 'public');
                }

                $healthProfessional = HealthProfessional::create(
                    array_merge(
                        Arr::except($data, ['clinics', 'password', 'password_confirmation', 'photo_profile', 'username']),
                        ['user_id' => $user->id]
                    )
                );

                if (!$healthProfessional) {
                    throw new \Exception('Health professional creation failed');
                }

                if (!empty($clinicsCreated)) {
                    $healthProfessional->clinics()->attach(
                        collect($clinicsCreated)->pluck('id')->toArray()
                    );
                }

                return $healthProfessional->load(['clinics', 'user']);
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
            }

            throw new \Exception('Latitude and longitude are required to fetch nearby health professionals');
        } catch (\Exception $exception) {
            throw new \Exception('Error fetching nearby health professionals: ' . $exception->getMessage());
        }
    }

    public function searchHealthProfessionals(string $query)
    {
        $terms = collect(preg_split('/\s+/', trim($query), -1, PREG_SPLIT_NO_EMPTY))
            ->filter()
            ->values();
//        dd($terms);
        $professionals = HealthProfessional::query()
            ->with('clinics')
            ->when($terms->isNotEmpty(), function ($queryBuilder) use ($terms) {
                $terms->each(function (string $term) use ($queryBuilder) {
                    $like = '%' . $term . '%';

                    $queryBuilder->where(function ($nestedQuery) use ($like) {
                        $nestedQuery->where('first_name', 'like', $like)
                            ->orWhere('last_name', 'like', $like)
                            ->orWhere('specialty', 'like', $like)
                            ->orWhereHas('clinics', function ($clinicQuery) use ($like) {
                                $clinicQuery->where('city', 'like', $like)
                                    ->orWhere('state', 'like', $like);
                            });
                    });
                });
            })
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();

        return $professionals->map(function (HealthProfessional $professional) {
            $professional->makeHidden(['cpf', 'created_at', 'updated_at']);
            return $professional;
        })->values();
    }

    public function getAuthenticatedHealthProfessional()
    {
        $user = auth()->user();

        if (!$user) {
            throw new \Exception('Usuario nao autenticado.');
        }

        $healthProfessional = $user->loadMissing('healthProfessional.user')->healthProfessional;

        if (!$healthProfessional) {
            throw new \Exception('Profissional de saude nao encontrado.');
        }

        return $healthProfessional->load(['clinics', 'user']);
    }
}
