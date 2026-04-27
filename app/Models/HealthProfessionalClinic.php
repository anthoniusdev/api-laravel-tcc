<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HealthProfessionalClinic extends Model
{
    protected $table = 'clinic_health_professional';
    protected $fillable = [
        'id',
        'health_professional_id',
        'clinic_id',
    ];
}
