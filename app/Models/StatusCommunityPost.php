<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

class StatusCommunityPost extends Model
{
    use HasUuids;

    protected $fillable = [
        'community_post_id',
        'guardian_id',
        'status'
    ];

    public function communityPost()
    {
        return $this->belongsTo(CommunityPost::class);
    }
}
