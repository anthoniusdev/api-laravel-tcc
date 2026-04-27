<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommunityPost extends Model
{
    use HasUuids, SoftDeletes;
    protected $fillable = [
        'community_id',
        'author_id',
        'content',
        'attachment_url',
        'attachment_type'
    ];

    public function community()
    {
        return $this->belongsTo(Community::class);
    }

    public function author()
    {
        return $this->belongsTo(Guardian::class, 'author_id');
    }

    public function status()
    {
        return $this->hasMany(StatusCommunityPost::class, 'community_post_id');
    }
}
