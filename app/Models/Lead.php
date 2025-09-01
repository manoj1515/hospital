<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Lead extends Model
{
    //
	
	use HasFactory;
	
	protected  $guarded = [];
	
	public function latest_enquiry()
	{
		return $this->hasOne(Enquiry::class)->latestOfMany();
	}

}
