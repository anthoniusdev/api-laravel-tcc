<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class PersonalAccessToken extends \Laravel\Sanctum\PersonalAccessToken
{
    use HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    public function newUniqueId()
    {
        return (string) Str::uuid7();
    }
}
