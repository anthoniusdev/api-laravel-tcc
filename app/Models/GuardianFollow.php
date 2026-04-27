<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class GuardianFollow extends Model
{
    use HasUuids;

    protected $fillable = [
        'id',
        'follower_id',
        'followed_id'
    ];

    public function follower()
    {
        return $this->belongsTo(Guardian::class, 'follower_id');
    }

    public function followed()
    {
        return $this->belongsTo(Guardian::class, 'followed_id');
    }

}
