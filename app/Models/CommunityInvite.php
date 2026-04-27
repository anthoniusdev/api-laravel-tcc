<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CommunityInvite extends Model
{
    use HasUuids, SoftDeletes;
    protected $table = 'community_invites';

    protected $fillable = [
        'community_id',
        'inviter_id',
        'invitee_id',
        'status'
    ];

    public function community()
    {
        return $this->belongsTo(Community::class);
    }

    public function inviter()
    {
        return $this->belongsTo(Guardian::class, 'inviter_id');
    }

    public function invitee()
    {
        return $this->belongsTo(Guardian::class, 'invitee_id');
    }
}
