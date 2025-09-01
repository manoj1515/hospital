<?php

namespace App\Http\Controllers\Pro;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(){
		$totalAppointments = \App\Models\Appointment::count();
    $totalDoctors = \App\Models\User::where('role', 'doctor')->count();
    $totalPatients = \App\Models\User::where('role', 'patient')->count();
    $totalCaseRecords = \App\Models\CaseRecord::count();

    return view('pro.dashboard.index', compact(
        'totalAppointments',
        'totalDoctors',
        'totalPatients',
        'totalCaseRecords'
    ));
        
    }
}
