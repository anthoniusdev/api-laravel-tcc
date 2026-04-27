<?php

namespace App\Services;

use App\Models\Guardian;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class GuardianService
{
    public function createGuardian(array $attributes, ?UploadedFile $photoProfile = null)
    {
        return DB::transaction(function () use ($attributes, $photoProfile) {
            $userCreated = (new UserService)->createUser([
                'username' => $attributes['username'],
                'email' => $attributes['email'],
                'password' => $attributes['password']
            ]);
            if ($photoProfile) {
                $path = $photoProfile->store('guardians', 'public');
                $attributes['photo_profile_path'] = $path;
            }
            $attributes['user_id'] = $userCreated->id;
            return Guardian::create($attributes);
        });
    }

    public function updateGuardian(array $attributes)
    {
        $guardian = auth()->user()->guardian;
        if (!$guardian) {
            throw new \Exception('Guardião não encontrado.');
        }
        $name = trim($attributes['name'] ?? '');
        $parts = explode(' ', $name);
        $firstName = array_shift($parts);
        $lastName = implode(' ', $parts);
        return DB::transaction(function () use ($attributes, $guardian, $firstName, $lastName) {
            if (isset($attributes['username']) || isset($attributes['email']) || isset($attributes['password'])) {
                $userAttributes = [];
                if (isset($attributes['username'])) {
                    $userAttributes['username'] = $attributes['username'];
                }
                if (isset($attributes['email'])) {
                    $userAttributes['email'] = $attributes['email'];
                }
                if (isset($attributes['password'])) {
                    $userAttributes['password'] = $attributes['password'];
                }
                (new UserService)->updateUser(attributes: $userAttributes, user: $guardian->user);
            }
            $guardian->update(array_merge($attributes, ['first_name' => $firstName, 'last_name' => $lastName]));
            return $guardian->load('user');
        });
    }

    public function getGuardian(Guardian $guardian)
    {
        $guardianWithUser = $guardian->load('user');
        $guardianWithUser->makeHidden(['created_at', 'updated_at', 'deleted_at', 'user_id']);
        if ($guardianWithUser->relationLoaded('user') && $guardianWithUser->user) {
            $guardianWithUser->user->makeHidden(['id', 'created_at', 'updated_at', 'deleted_at', 'password']);
            if ($guardianWithUser->user->id !== auth()->user()->id) {
                $guardianWithUser->user->makeHidden(['email_verified_at']);
            }
        }
        $guardianWithUser->followers_count = $guardian->followers()->count();
        $guardianWithUser->followed_count = $guardian->followed()->count();
        $guardianWithUser->communities_count = $guardian->communities()->count();
        $guardianWithUser->is_following = auth()->user()->guardian && $guardian->followers()->where('follower_id', auth()->user()->guardian->id)->exists();
        return $guardianWithUser;
    }

    /**
     * @throws \Exception
     */
    public function followGuardian(Guardian $guardianToFollow)
    {

        $currentGuardian = auth()->user()->guardian;
        if (!$currentGuardian) {
            throw new \Exception('Guardião não encontrado.');
        }
        if ($currentGuardian->followed()->where('followed_id', $guardianToFollow->id)->exists()) {
            throw new \Exception('Você já está seguindo este usuário.');
        }
        if ($currentGuardian->id === $guardianToFollow->id) {
            throw new \Exception('Não é possível seguir a si mesmo.');
        }
        try {
            $currentGuardian->followed()->attach($guardianToFollow->id);
            return true;
        } catch (\Exception $exception) {
            throw new \Exception('Erro ao seguir usuário: ' . $exception->getMessage());
        }

    }

    /**
     * @throws \Exception
     */
    public function unfollowGuardian(Guardian $guardianToUnfollow)
    {
        $currentGuardian = auth()->user()->guardian;
        if (!$currentGuardian) {
            throw new \Exception('Guardião não encontrado.');
        }
        if (!$currentGuardian->followed()->where('followed_id', $guardianToUnfollow->id)->exists()) {
            throw new \Exception('Você não está seguindo este usuário.');
        }
        if ($currentGuardian->id === $guardianToUnfollow->id) {
            throw new \Exception('Não é possível deixar de seguir a si mesmo.');
        }

        try {
            $currentGuardian->followed()->detach($guardianToUnfollow->id);
            return true;
        } catch (\Exception $exception) {
            throw new \Exception('Erro ao deixar de seguir usuário: ' . $exception->getMessage());
        }
    }

    public function getTopGuardians(int $limit)
    {
        return Guardian::query()
            ->withCount('followed')
            ->orderByDesc('followed_count')
            ->orderByDesc('id')
            ->limit($limit)
            ->get()
            ->each(function (Guardian $guardian) {
                $guardian->makeHidden(['created_at', 'updated_at', 'deleted_at', 'user_id']);
                $guardian->loadMissing('user');
                if ($guardian->user) {
                    $guardian->user->makeHidden(['email', 'phone', 'created_at', 'updated_at', 'deleted_at']);
                }
                $guardian->followers_count = $guardian->followers()->count();
                $guardian->followed_count = $guardian->followed()->count();
                $guardian->communities_count = $guardian->communities()->count();
                $guardian->is_following
                    = auth()->user()->guardian && $guardian->followers()->where('follower_id', auth()->user()->guardian->id)->exists();
            });
    }
}
