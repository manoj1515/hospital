<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VitalSign extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'heart_rate',
        'systolic_bp',
        'diastolic_bp',
        'temperature',
        'oxygen_saturation',
        'bmi',
        'height_cm',
        'weight_kg',
    ];

    public function patient()
    {
        return $this->belongsTo(User::class, 'patient_id');
    }
}
