<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\Appointment;
use App\Models\User;
use App\Models\CaseRecord;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DashboardExport;

class DashboardController extends Controller
{






    public function index(Request $request)
    {
        $hospitalId = auth()->user()->hospital_id;

        // ✅ Today Appointments
        $todayAppointments = Appointment::with(['patient', 'doctor'])
            ->where('hospital_id', $hospitalId)
            ->whereDate('appointment_date', Carbon::today())
            ->orderBy('appointment_date', 'asc')
            ->get();

        // ✅ Upcoming Appointments
        $upcomingAppointments = Appointment::with(['patient', 'doctor'])
            ->where('hospital_id', $hospitalId)
            ->whereDate('appointment_date', '>', Carbon::today())
            ->orderBy('appointment_date', 'asc')
            ->get();

        // Load doctors for dropdown
        $doctors = User::where('hospital_id', $hospitalId)
            ->where('role', 'doctor')
            ->get();

        return view('doctor.dashboard.index', compact(
            'todayAppointments',
            'upcomingAppointments',
            'doctors'
        ));
    }

    public function saveFeedback(Request $request)
{
    $request->validate([
        'appointment_id' => 'required|exists:appointments,id',
        'feedback' => 'nullable|string|max:1000',
    ]);

    $appointment = Appointment::findOrFail($request->appointment_id);
    $appointment->feedback = $request->feedback;
    $appointment->save();

    return back()->with('success', 'Feedback saved successfully!');
}


public function postponeAppointment(Request $request)
{
    $request->validate([
        'appointment_id' => 'required|exists:appointments,id',
        'new_date' => 'required|date|after:today',
    ]);

    $appointment = Appointment::findOrFail($request->appointment_id);

    // Update the appointment date
    $appointment->appointment_date = $request->new_date;
    $appointment->save();

    return back()->with('success', 'Appointment postponed to ' . \Carbon\Carbon::parse($request->new_date)->format('d M Y'));
}


 // ✅ Postpone (Delete Appointment)
    public function deleteAppointment(Request $request)
    {
        $request->validate([
            'appointment_id' => 'required|exists:appointments,id',
        ]);

        $appointment = Appointment::findOrFail($request->appointment_id);
        $appointment->delete();

        return back()->with('success', 'Appointment has been postpond successfully!');
    }


        // ✅ Export Dashboard Data to Excel
    // public function exportDashboard()
    // {
    //     // Only doctors can export
    //     if (auth()->user()->role !== 'doctor') {
    //         abort(403, 'Unauthorized');
    //     }

    //     return Excel::download(new DashboardExport(auth()->user()->hospital_id), 'dashboard_data.xlsx');
    // }
// public function exportDashboard()
// {
//     if (auth()->user()->role !== 'doctor') {
//         abort(403, 'Unauthorized');
//     }

//     return Excel::download(new DashboardExport(auth()->user()->hospital_id), 'dashboard_data.xlsx');
// }
// ...existing code...
public function exportDashboard()
{
    if (auth()->user()->role !== 'doctor') {
        abort(403, 'Unauthorized');
    }

    return \Maatwebsite\Excel\Facades\Excel::download(
        new \App\Exports\DashboardExport(auth()->user()->hospital_id),
        'dashboard_data.xlsx'
    );
}
// ...existing code...
  

    public function receptionist(Request $request)
{
    $hospitalId = auth()->user()->hospital_id;
    $branchId = $request->input('branch_id');

    // Check if 'branch_id' column exists in 'appointments' table
    $hasBranchId = \Schema::hasColumn('appointments', 'branch_id');

    $dailyPatientsQuery = \DB::table('appointments')
        ->selectRaw('appointment_date, COUNT(patient_id) as total')
        ->where('hospital_id', $hospitalId);

    if ($hasBranchId && $branchId) {
        $dailyPatientsQuery->where('branch_id', $branchId);
    }

    $dailyPatients = $dailyPatientsQuery
        ->groupBy('appointment_date')
        ->orderBy('appointment_date', 'asc')
        ->pluck('total', 'appointment_date');

    $totalAppointments = Appointment::where('hospital_id', $hospitalId)->count();
    $totalDoctors = User::where('hospital_id', $hospitalId)
        ->where('role', 'doctor')
        ->count();
    $totalPatients = User::where('hospital_id', $hospitalId)
        ->where('role', 'patient')
        ->count();
    $totalCaseRecords = CaseRecord::count();

    $leads = Lead::where("status", "confirm")
        ->with('latest_enquiry')
        ->latest()
        ->take(10)
        ->get();

    $monthlyBilling = DB::table('sales')
        ->selectRaw('DATE_FORMAT(created_at, "%b") as month, SUM(total) as amount')
        ->groupBy('month')
        ->orderByRaw('MIN(created_at)')
        ->pluck('amount', 'month');

    $todayIncome = DB::table('sales')
        ->whereDate('created_at', date('Y-m-d'))
        ->sum('total');

    // ✅ Today's Appointments
    $todayAppointments = Appointment::with(['patient', 'doctor'])
        ->where('hospital_id', $hospitalId)
        ->whereDate('appointment_date', now()->toDateString())
        ->orderBy('appointment_date', 'asc')
        ->get();

    // ✅ Upcoming Appointments (Tomorrow onwards)
    $upcomingAppointments = Appointment::with(['patient', 'doctor'])
        ->where('hospital_id', $hospitalId)
        ->whereDate('appointment_date', '>', now()->toDateString())
        ->orderBy('appointment_date', 'asc')
        ->get();

    return view('receptionist.dashboard.index', compact(
        'totalAppointments',
        'totalDoctors',
        'totalPatients',
        'monthlyBilling',
        'todayIncome',
        'leads',
        'totalCaseRecords',
        'dailyPatients',
        'todayAppointments',
        'upcomingAppointments'
    ));
}

}
