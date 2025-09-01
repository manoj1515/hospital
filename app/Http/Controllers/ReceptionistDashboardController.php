<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Appointment;

class ReceptionistDashboardController extends Controller
{
    public function index()
{
    $hospitalId = auth()->user()->hospital_id;

    // Today's Appointments
    $todaysAppointments = \App\Models\Appointment::with(['patient', 'doctor'])
        ->where('hospital_id', $hospitalId)
        ->whereDate('appointment_date', today())
        ->orderBy('appointment_date', 'asc')
        ->get();

    // Upcoming Appointments
    $upcomingAppointments = \App\Models\Appointment::with(['patient', 'doctor'])
        ->where('hospital_id', $hospitalId)
        ->whereDate('appointment_date', '>', today())
        ->orderBy('appointment_date', 'asc')
        ->get();

    // Other dashboard data...
    $totalAppointments = \App\Models\Appointment::where('hospital_id', $hospitalId)->count();
    $totalPatients = \App\Models\User::where('hospital_id', $hospitalId)->where('role', 'patient')->count();
    $totalCaseRecords = 0; // Replace with your logic
    $todayIncome = \App\Models\Payment::where('hospital_id', $hospitalId)->whereDate('paid_at', today())->sum('amount');
    $monthlyBilling = collect(); // Replace with your logic
    $dailyPatients = collect(); // Replace with your logic

    return view('receptionist.dashboard.index', compact(
        'todaysAppointments',
        'upcomingAppointments',
        'totalAppointments',
        'totalPatients',
        'totalCaseRecords',
        'todayIncome',
        'monthlyBilling',
        'dailyPatients'
    ));
}
}