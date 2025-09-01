<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use DB;

class AdminDashboardController extends Controller
{
    public function index(){
		
		
        $pageTitle = 'Dashboard';
		$hospitalId = auth()->user()->hospital_id;

		$totalAppointments = \App\Models\Appointment::where('hospital_id', $hospitalId)->count();

		$totalDoctors = \App\Models\User::where('hospital_id', $hospitalId)
		->where('role', 'doctor')
		->count();

		$totalPatients = \App\Models\User::where('hospital_id', $hospitalId)
		->where('role', 'patient')
		->count();

		$totalCaseRecords = \App\Models\CaseRecord::count();
		
		$hospitalId = auth()->user()->hospital_id;

		$dailyPatients = DB::table('appointments')
        ->selectRaw('appointment_date, COUNT(patient_id) as total')
        ->where('hospital_id', $hospitalId)
        ->when(auth()->user()->role === 'receptionist', function ($query) {
            $query->where('branch_id', auth()->user()->branch_id);
        })
        ->groupBy('appointment_date')
        ->orderBy('appointment_date')
        ->pluck('total', 'appointment_date');
		
		
		$monthlyBilling = DB::table('sales')
		->selectRaw('DATE_FORMAT(created_at, "%b") as month, SUM(total) as amount')
		 
		->groupBy('month')
		->orderByRaw('MIN(created_at)')
		->pluck('amount', 'month');

		
		 

    
	
	
	
	 return view('doctor.dashboard.index', compact(
        'totalAppointments',
        'totalDoctors',
        'totalPatients',
        'dailyPatients',
        'monthlyBilling',
        'totalCaseRecords'
    ));
    
}
}
