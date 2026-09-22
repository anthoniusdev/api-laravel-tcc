<?php

namespace Tests\Feature;

use App\Models\Guardian;
use App\Models\HealthProfessional;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class AuthAndMessagingTest extends TestCase
{
    use RefreshDatabase;

    public function test_professional_can_register_and_login(): void
    {
        $registerResponse = $this->postJson('/api/health-professional', [
            'first_name' => 'Marina',
            'last_name' => 'Silva',
            'username' => 'marina.silva',
            'email' => 'marina@example.com',
            'phone' => '11999999999',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'professional_registration_number' => 'CRM-12345',
            'specialty' => 'Psicologia',
            'cpf' => '12345678900',
            'bio' => 'Profissional especializada em TEA.',
            'years_of_experience' => 8,
            'clinics' => [],
        ]);

        $registerResponse
            ->assertCreated()
            ->assertJsonPath('data.first_name', 'Marina')
            ->assertJsonPath('data.user.username', 'marina.silva');

        $loginResponse = $this->postJson('/api/auth/login', [
            'username' => 'marina.silva',
            'password' => 'password123',
        ]);

        $loginResponse
            ->assertOk()
            ->assertJsonStructure([
                'access_token',
                'token_type',
                'user' => [
                    'id',
                    'username',
                    'email',
                    'profile_type',
                    'health_professional' => [
                        'id',
                        'first_name',
                        'last_name',
                    ],
                ],
            ])
            ->assertJsonPath('user.profile_type', 'professional')
            ->assertJsonPath('user.health_professional.first_name', 'Marina');
    }

    public function test_guardian_and_professional_can_exchange_messages(): void
    {
        [$guardianUser, $guardian] = $this->createGuardian(
            username: 'guardian.one',
            email: 'guardian@example.com',
            firstName: 'Ana',
            lastName: 'Souza',
            phone: '11911111111'
        );

        [$professionalUser, $professional] = $this->createProfessional(
            username: 'professional.one',
            email: 'professional@example.com',
            firstName: 'Carlos',
            lastName: 'Lima',
            phone: '11922222222',
            cpf: '98765432100',
            registrationNumber: 'CRP-98765',
            specialty: 'Terapia Ocupacional'
        );

        Sanctum::actingAs($guardianUser);

        $this->postJson('/api/message-private', [
            'receiver_id' => $professional->id,
            'content' => 'Olá, preciso conversar sobre acompanhamento.',
        ])->assertCreated();

        Sanctum::actingAs($professionalUser);

        $professionalConversations = $this->getJson('/api/message-private/conversations');

        $professionalConversations
            ->assertOk()
            ->assertJsonPath('data.0.other_user.type', 'guardian')
            ->assertJsonPath('data.0.other_user.id', $guardian->id)
            ->assertJsonPath('data.0.unread_count', 1);

        $professionalConversation = $this->getJson('/api/message-private/conversation/' . $guardian->id);

        $professionalConversation
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.sender_by', 'other')
            ->assertJsonPath('data.0.status', 'read');

        $this->postJson('/api/message-private', [
            'receiver_id' => $guardian->id,
            'content' => 'Claro, podemos conversar sim.',
        ])->assertCreated();

        Sanctum::actingAs($guardianUser);

        $guardianConversations = $this->getJson('/api/message-private/conversations');

        $guardianConversations
            ->assertOk()
            ->assertJsonPath('data.0.other_user.type', 'professional')
            ->assertJsonPath('data.0.other_user.id', $professional->id)
            ->assertJsonPath('data.0.unread_count', 1);

        $guardianConversation = $this->getJson('/api/message-private/conversation/' . $professional->id);

        $guardianConversation
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonPath('data.0.sender_by', 'me')
            ->assertJsonPath('data.1.sender_by', 'other')
            ->assertJsonPath('data.1.status', 'read');
    }

    public function test_guardian_can_send_message_using_professional_user_id(): void
    {
        [$guardianUser] = $this->createGuardian(
            username: 'guardian.sender',
            email: 'guardian.sender@example.com',
            firstName: 'Bruna',
            lastName: 'Rocha',
            phone: '11933333333'
        );

        [$professionalUser, $professional] = $this->createProfessional(
            username: 'professional.receiver',
            email: 'professional.receiver@example.com',
            firstName: 'Diego',
            lastName: 'Melo',
            phone: '11944444444',
            cpf: '12312312399',
            registrationNumber: 'CRP-11111',
            specialty: 'Fonoaudiologia'
        );

        Sanctum::actingAs($guardianUser);

        $this->postJson('/api/message-private', [
            'receiver_id' => $professionalUser->id,
            'content' => 'Oi, gostaria de agendar uma conversa.',
        ])->assertCreated();

        Sanctum::actingAs($professionalUser);

        $this->getJson('/api/message-private/conversation/' . $guardianUser->id)
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.sender_by', 'other');

        $this->getJson('/api/message-private/conversations')
            ->assertOk()
            ->assertJsonPath('data.0.other_user.type', 'guardian');
    }

    private function createGuardian(
        string $username,
        string $email,
        string $firstName,
        string $lastName,
        string $phone
    ): array {
        $user = User::query()->create([
            'username' => $username,
            'email' => $email,
            'password' => 'password123',
        ]);

        $guardian = Guardian::query()->create([
            'user_id' => $user->id,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'phone' => $phone,
        ]);

        return [$user, $guardian];
    }

    private function createProfessional(
        string $username,
        string $email,
        string $firstName,
        string $lastName,
        string $phone,
        string $cpf,
        string $registrationNumber,
        string $specialty
    ): array {
        $user = User::query()->create([
            'username' => $username,
            'email' => $email,
            'password' => 'password123',
        ]);

        $professional = HealthProfessional::query()->create([
            'user_id' => $user->id,
            'first_name' => $firstName,
            'last_name' => $lastName,
            'phone' => $phone,
            'email' => $email,
            'cpf' => $cpf,
            'professional_registration_number' => $registrationNumber,
            'specialty' => $specialty,
        ]);

        return [$user, $professional];
    }
}
