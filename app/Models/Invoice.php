<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    protected $fillable = [
        'patient_id',
        'case_id',
        'invoice_type',
        'invoice_date',
        'total_amount',
        'tax',
        'discount',
        'grand_total',
        'created_by',
    ];

    // Relationship: Invoice belongs to a Patient
    public function patient()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship: Invoice belongs to a Case
    public function case()
    {
        return $this->belongsTo(CaseRecord::class, 'case_id');
    }

    // Relationship: Invoice created by a user (optional)
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
