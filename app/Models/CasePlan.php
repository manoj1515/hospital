<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CasePlan extends Model
{
    use HasFactory;

    protected $table = 'case_plans';

    protected $fillable = [
        'hospital_id',
        'plan_name',
        'duration',
        'changes',
        'description',
    ];

    // Relationship with Hospital (assuming you have a Hospital model)
    public function hospital()
    {
        return $this->belongsTo(Hospital::class);
    }
}
