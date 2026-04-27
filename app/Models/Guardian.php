<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Guardian extends Model
{
    use HasUuids;

    protected $fillable = [
        'id',
        'first_name',
        'last_name',
        'phone',
        'phone_verified_at',
        'photo_profile_path',
        'user_id'
    ];


    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function communities(): HasMany
    {
        return $this->hasMany(CommunityGuardian::class, 'guardian_id', 'id');
    }

    public function followed(): BelongsToMany
    {
        return $this->belongsToMany(Guardian::class, 'guardian_follows', 'follower_id', 'followed_id')->withTimestamps();
    }

    public function followers(): BelongsToMany
    {
        return $this->belongsToMany(Guardian::class, 'guardian_follows', 'followed_id', 'follower_id')->withTimestamps();
    }
}
