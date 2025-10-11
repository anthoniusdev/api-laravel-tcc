<?php

namespace App\Services;

use App\Models\Guardian;
use Illuminate\Support\Facades\DB;

class GuardianService
{
    public function createGuardian(array $attributes)
    {
        return DB::transaction(function () use ($attributes) {
            $userCreated = (new UserService)->createUser([
                'username' => $attributes['username'],
                'email' => $attributes['email'],
                'password' => $attributes['password']
            ]);
            $attributes['user_id'] = $userCreated->id;
            return Guardian::create($attributes);
        });
    }
}
            