<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Community extends Model
{
    protected $fillable = [
        'name',
        'description',
        'created_by',
        'image_url',
        'is_active'
    ];

    public function owner(): Guardian
    {
        return Guardian::find($this->created_by);
    }

    public function members(): HasMany
    {
        return $this->hasMany(CommunityGuardian::class, 'community_id', 'id');
    }

    public function admins(): HasMany
    {
        return $this->members()->where('role', 'admin');
    }
}
