<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Relations\Pivot;

class CommunityGuardian extends Pivot
{
    use HasUuids;
    protected $table = 'community_guardians';

    protected $fillable = [
        'community_id',
        'guardian_id',
        'role',
    ];

    public function community(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Community::class);
    }

    public function guardian(): \Illuminate\Database\Eloquent\Relations\BelongsTo
    {
        return $this->belongsTo(Guardian::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }
}
