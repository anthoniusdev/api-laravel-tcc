<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserService
{
    public function createUser(array $attributes)
    {
        return DB::transaction(function () use ($attributes) {
            return User::create([
                'username' => $attributes['username'],
                'email' => $attributes['email'],
                'password' => Hash::make($attributes['password'])
            ]);
        });
    }

    public function login(array $credentials)
    {
//        return $credentials;
        if (Auth::attempt([
                'email' => $credentials['username'],
                'password' => $credentials['password']
            ]) ||
            Auth::attempt([
                'username' => $credentials['username'],
                'password' => $credentials['password']
            ])) {
//            $user = User::findOrFail(Auth::id());
            $user = User::query()
                ->with(['guardian', 'healthProfessional'])
                ->findOrFail(Auth::id());

            $profileService = new UserProfileService();
            $user->profile_type = $profileService->getProfileType($user);

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'access_token' => $token,
                'token_type' => 'Bearer',
                'user' => $user,
            ];
        }

        return null;
    }

    public function logout()
    {
        Auth::logout();

    }

    public function updateUser(array $attributes, User $user)
    {
        return DB::transaction(function () use ($attributes, $user) {
            if (isset($attributes['username'])) {
                $user->username = $attributes['username'];
            }
            if (isset($attributes['email'])) {
                $user->email = $attributes['email'];
            }
            if (isset($attributes['password'])) {
                $user->password = bcrypt($attributes['password']);
            }
            $user->save();
            return $user;
        });
    }
}
