<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MessagePrivate extends Model
{
    use SoftDeletes, HasUuids;
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'content',
        'attachment_url',
        'attachment_type'
    ];
}
