<?php

namespace App\Services;

use App\Models\Guardian;
use App\Models\HealthProfessional;
use App\Models\User;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class UserProfileService
{
    public function loadProfiles(User $user): User
    {
        return $user->loadMissing(['guardian', 'healthProfessional']);
    }

    public function getProfileType(User $user): ?string
    {
        $this->loadProfiles($user);

        if ($user->guardian) {
            return 'guardian';
        }

        if ($user->healthProfessional) {
            return 'professional';
        }

        return null;
    }

    public function resolveParticipant(string $participantId): array
    {
        $user = User::query()
            ->with(['guardian.user', 'healthProfessional.user'])
            ->find($participantId);

        if ($user?->guardian) {
            return [
                'type' => 'guardian',
                'profile' => $user->guardian,
                'user' => $user,
            ];
        }

        if ($user?->healthProfessional) {
            return [
                'type' => 'professional',
                'profile' => $user->healthProfessional,
                'user' => $user,
            ];
        }

        $guardian = Guardian::query()->with('user')->find($participantId);

        if ($guardian && $guardian->user) {
            return [
                'type' => 'guardian',
                'profile' => $guardian,
                'user' => $guardian->user,
            ];
        }

        $healthProfessional = HealthProfessional::query()->with('user')->find($participantId);

        if ($healthProfessional && $healthProfessional->user) {
            return [
                'type' => 'professional',
                'profile' => $healthProfessional,
                'user' => $healthProfessional->user,
            ];
        }

        throw (new ModelNotFoundException())->setModel(Guardian::class, [$participantId]);
    }

    public function getProfileSummary(User $user): ?array
    {
        $this->loadProfiles($user);

        if ($user->guardian) {
            return [
                'id' => $user->guardian->id,
                'user_id' => $user->id,
                'type' => 'guardian',
                'first_name' => $user->guardian->first_name,
                'last_name' => $user->guardian->last_name,
                'photo_profile_path' => $user->guardian->photo_profile_path,
            ];
        }

        if ($user->healthProfessional) {
            return [
                'id' => $user->healthProfessional->id,
                'user_id' => $user->id,
                'type' => 'professional',
                'first_name' => $user->healthProfessional->first_name,
                'last_name' => $user->healthProfessional->last_name,
                'photo_profile_path' => $user->healthProfessional->photo_profile_path,
                'specialty' => $user->healthProfessional->specialty,
            ];
        }

        return null;
    }
}
