<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserDetail extends Model
{
    protected $table = 'user_details';

    protected $fillable = [
       'dob', 'nationalid','gender','blood_group','height','weight','allergies','medical_history','emergency_contact_person',
       'emergency_contact','sms'
    ];
    public function details()
    {
        return $this->belongsTo(User::class);
    } 
	public function case_plan()
	{
		return $this->belongsTo(CasePlan::class, 'case_plan_id');
	}
	
	public function patient()
    {
        return $this->belongsTo(User::class);
    }
	
	
}
