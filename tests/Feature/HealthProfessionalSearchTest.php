<?php

namespace Tests\Feature;

use App\Models\Clinic;
use App\Models\HealthProfessional;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class HealthProfessionalSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_searches_health_professionals_by_name_specialty_city_and_state(): void
    {
        Sanctum::actingAs($this->createUser('search-owner', 'owner@example.com'));

        $matchingProfessional = $this->createProfessional(
            username: 'carlos.lima',
            email: 'carlos@example.com',
            firstName: 'Carlos',
            lastName: 'Lima',
            specialty: 'Neurologia'
        );

        $matchingClinic = Clinic::query()->create([
            'name' => 'Clinica Salvador',
            'city' => 'Salvador',
            'state' => 'BA',
            'street' => 'Rua A',
            'number' => '100',
            'neighborhood' => 'Centro',
            'cep' => '40000-000',
            'phone' => '71999999999',
            'email' => 'clinica.salvador@example.com',
        ]);

        $matchingProfessional->clinics()->attach($matchingClinic->id);

        $otherProfessional = $this->createProfessional(
            username: 'marina.sousa',
            email: 'marina@example.com',
            firstName: 'Marina',
            lastName: 'Sousa',
            specialty: 'Psicologia'
        );

        $otherClinic = Clinic::query()->create([
            'name' => 'Clinica Sao Paulo',
            'city' => 'Sao Paulo',
            'state' => 'SP',
            'street' => 'Rua B',
            'number' => '200',
            'neighborhood' => 'Centro',
            'cep' => '01000-000',
            'phone' => '11999999999',
            'email' => 'clinica.saopaulo@example.com',
        ]);

        $otherProfessional->clinics()->attach($otherClinic->id);

        $this->getJson('/api/health-professional/search?query=Carlos')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.id', $matchingProfessional->id);

        $this->getJson('/api/health-professional/search?query=Neurologia')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.id', $matchingProfessional->id);

        $this->getJson('/api/health-professional/search?query=Salvador')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.id', $matchingProfessional->id);

        $this->getJson('/api/health-professional/search?query=BA')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.id', $matchingProfessional->id);

        $this->getJson('/api/health-professional/search?query=Carlos Salvador')
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('data.0.id', $matchingProfessional->id);
    }

    private function createUser(string $username, string $email): User
    {
        return User::query()->create([
            'username' => $username,
            'email' => $email,
            'password' => 'password123',
        ]);
    }

    private function createProfessional(
        string $username,
        string $email,
        string $firstName,
        string $lastName,
        string $specialty
    ): HealthProfessional {
        $user = $this->createUser($username, $email);

        return HealthProfessional::query()->create([
            'user_id' => $user->id,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'phone' => fake()->numerify('11#########'),
            'email' => $email,
            'cpf' => fake()->unique()->numerify('###########'),
            'professional_registration_number' => fake()->unique()->bothify('REG-#####'),
            'specialty' => $specialty,
        ]);
    }
}
