<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserService
{
    public function createUser(array $attributes)
    {
        return DB::transaction(function () use ($attributes) {
            return User::create([
                'username' => $attributes['username'],
                'email' => $attributes['email'],
                'password' => bcrypt($attributes['password'])
            ]);
        });
    }

    public function login(array $credentials)
    {
        if (Auth::attempt([
                'email' => $credentials['username'],
                'password' => $credentials['password']
            ]) ||
            Auth::attempt([
                'username' => $credentials['username'],
                'password' => $credentials['password']
            ])) {
            $user = Auth::user();
            if($user->guardian){
                $user->load('guardian');
            }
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
