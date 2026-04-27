<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static create(array $data)
 */
class Clinic extends Model
{
    use HasUuids;

    protected $fillable = [
        'name',
        'street',
        'number',
        'neighborhood',
        'city',
        'latitude',
        'longitude',
        'state',
        'cep',
        'phone',
        'email',
    ];

    public function professionals()
    {
        return $this->belongsToMany(HealthProfessional::class, 'clinic_health_professional',
            'clinic_id',
            'health_professional_id');
    }
}
