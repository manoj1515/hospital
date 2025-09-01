<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserDetail;
use DataTables;
use App\Models\Hospital;
use App\Models\SubscriptionPackage;
use App\Models\CasePlan;use App\Models\Branch;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use App\Models\Appointment;

class PatientController extends Controller
{
public function index(Request $request)

{
    $pageTitle = 'Patient List';
    $doctors = User::with('detail')->where('role', 'doctor')->get();

    if ($request->ajax()) {
        $hospitalId = auth()->user()->hospital_id;
    
      // $departments = User::where('role', 'patient')
    // ->where('hospital_id', $hospitalId)
    // ->where('branch_id', auth()->user()->branch_id)
    // ->get();
$loggedInUser = auth()->user();

$departments = User::where('role', 'patient')
    ->where('hospital_id', $loggedInUser->hospital_id); 


if ($loggedInUser->role == 'admin') {
    
}else{
	
	$departments->where('branch_id', $loggedInUser->branch_id);
}

		$departments = $departments->get();

        return DataTables::of($departments)
            ->addIndexColumn()
			->addColumn('patient_id', function ($user) {
                return $user->patient_id ? $user->patient_id : 'N/A';
            })
            ->addColumn('department_name', function ($user) {
                return $user->department_id ? $user->department->name : 'N/A';
            })
            ->addColumn('photo', function ($user) {
                if ($user->photo && \Storage::disk('public')->exists($user->photo)) {
                    return '<img src="' . asset('storage/' . $user->photo) . '" width="50px" height="50px" class="rounded-circle" />';
                }
                return '<span class="text-muted">-</span>';
            })
            ->addColumn('action', function ($row) {
				
				$edit = url('/admin/patient/edit/' . $row->id);
                $editUrl = '<a href="' . $edit . '" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                        <i class="bi bi-pencil-square"></i>
                    </a>';
                $viewUrl = url('/admin/patient/show/' . $row->id);
				$deleteButton='<button class="btn btn-sm btn-outline-danger delete-btn" data-id="' . $row->id . '" title="Delete">
                        <i class="bi bi-trash"></i>
                    </button>';
				
				if(!$this->hasPermission("edit_patients")){
					$editUrl='';
				}
				if(!$this->hasPermission("delete_patients")){
					$deleteButton='';
				}

                return '
                    '.$editUrl.'
                    <a href="' . $viewUrl . '" class="btn btn-sm btn-outline-info me-1" title="View">
                        <i class="bi bi-eye"></i>
                    </a>
                    '.$deleteButton.'
                ';
            })
            ->rawColumns(['action', 'photo'])
            ->make(true);
    }

    $casePlans = CasePlan::where('hospital_id', auth()->user()->hospital_id)->get();
    return view('admin.patients.patient_list', compact('casePlans', 'doctors', 'pageTitle'));
}


 public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'patient_id' => 'required|string|unique:users,patient_id',
        'phone' => 'required|string|max:15',
        'dob' => 'nullable|date',
        'n_id' => 'nullable|string|max:20',
        'gender' => 'nullable|in:male,female',
        'blood_group' => 'nullable|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
        'height' => 'nullable|numeric',
        'weight' => 'nullable|numeric',
        'allergies' => 'nullable|string',
        'medical_history' => 'nullable|string',
        'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        'emergency_contact_person' => 'nullable|string|max:255',
        'emergency_contact' => 'nullable|string|max:15',
        'doctor_id' => 'nullable|exists:users,id',
        'occupation' => 'nullable|string|max:255',
        'marital_status' => 'nullable|string|max:50',
        'alternate_phone' => 'nullable|string|max:15',
        'address' => 'nullable|string',
        'branch_id' => 'nullable|integer',
        'referred_by' => 'nullable|string|max:255',
        'case_plan_id' => 'nullable|integer',
        'plan_valid_until' => 'nullable|date',
    ]);

    $hospitalId = auth()->user()->hospital_id;
    $hospital = Hospital::find($hospitalId);
    $subscriptionPackage = $hospital->subscription_package;
	
$package = is_numeric($subscriptionPackage)
    ? SubscriptionPackage::find($subscriptionPackage)
    : SubscriptionPackage::where('package_name', $subscriptionPackage)->first();

    if (!$package) {
    if ($request->ajax()) {
        return response()->json(['error' => 'Subscription package not found!'], 422);
    }
    return redirect()->back()->with('error', 'Subscription package not found!')->withInput();
}
    $doctorLimit = $package->patient_limit;
    $currentDoctorCount = User::where('role', 'admin')
                              ->where('hospital_id', $hospitalId)
                              ->count();

    if ($currentDoctorCount >= $doctorLimit) {
    if ($request->ajax()) {
        return response()->json(['error' => 'patient limit reached for this subscription package.'], 422);
    }
    return redirect()->back()->with('error', 'patient limit reached for this subscription package.')->withInput();
}

    try {
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');
        }

        $patient = new User();
        $patient->name = $request->name;
        $patient->patient_id = $request->patient_id;
        $patient->patient_id = $request->patient_id;
        $patient->email = $request->email;
        $patient->password = Hash::make($request->password);
        $patient->phone = $request->phone;
        $patient->photo = $photoPath;
        $patient->doctor_id = $request->doctor_id ?? null;
        $patient->address = $request->input('address');
		$patient->department_id = null;
        $patient->branch_id = $request->input('branch_id');
        $patient->hospital_id = $hospitalId;
        $patient->role = 'patient';
      if ($patient->save()) {
    \Log::info('Patient saved successfully: ' . $patient->id);
} else {
    \Log::error('Patient save failed');
}
        $detail = new UserDetail();
        $detail->user_id = $patient->id;
        $detail->dob = $request->dob;
        $detail->nationalid = $request->n_id;
        $detail->gender = $request->gender;
        $detail->blood_group = $request->blood_group;
        $detail->height = $request->height;
        $detail->weight = $request->weight;
        $detail->allergies = $request->allergies;
        $detail->medical_history = $request->medical_history;
        $detail->emergency_contact_person = $request->emergency_contact_person;
        $detail->emergency_contact = $request->emergency_contact;
        $detail->sms = $request->has('sms');
        $detail->occupation = $request->occupation;
        $detail->marital_status = $request->marital_status;
        $detail->alternate_phone = $request->alternate_phone;
        $detail->referred_by = $request->referred_by;
        $detail->case_plan_id = $request->case_plan_id;
        $detail->plan_valid_until = $request->plan_valid_until;
        $detail->save();

        return redirect()->back()->with('success', 'Patient registered successfully.');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Failed to register patient: ' . $e->getMessage())->withInput();
    }
}


public function create(){
    $pageTitle = 'Add Patient';
    $doctors = User::with('detail')->where('role', 'doctor')->get();
    $casePlans = CasePlan::where('hospital_id', auth()->user()->hospital_id)->get();
    $branches = Branch::where('hospital_id', auth()->user()->hospital_id)->get();

    return view('admin.patients.create', compact('pageTitle', 'doctors', 'casePlans', 'branches'));
}

  public function edit(Request $request, $id)
{ 
    $pageTitle = 'Edit Patient';
$doctors = User::with('detail')
    ->where('role', 'doctor')
    ->where('hospital_id', auth()->user()->hospital_id)
   // ->where('branch_id', auth()->user()->branch_id)
    ->get(); 
$patient = User::with('detail')
    ->where('id', $id)
    ->where('role', 'patient') 
    ->where('hospital_id', auth()->user()->hospital_id)
   // ->where('branch_id', auth()->user()->branch_id)
    ->firstOrFail();
//echo "<pre>";	print_r($patient->detail->dob);
    $casePlans = CasePlan::where('hospital_id', auth()->user()->hospital_id)->get();
    $branches = Branch::where('hospital_id', auth()->user()->hospital_id)->get();

    return view('admin.patients.edit', compact('pageTitle', 'doctors', 'casePlans', 'patient', 'branches'));
}
    
   public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $id,
        'patient_id' => 'required|string|unique:users,patient_id,' . $id,
    ]);

    $patient = User::findOrFail($id);

    if ($request->hasFile('photo')) {
		$folderPath = storage_path('app/public/photos');
		if (!file_exists($folderPath)) {
			mkdir($folderPath, 0755, true);
		}
		if ($patient->photo && Storage::disk('public')->exists($patient->photo)) {
			Storage::disk('public')->delete($patient->photo);
		}
		$fileName = time() . '_' . uniqid() . '.' . $request->file('photo')->getClientOriginalExtension();
		$photoPath = $request->file('photo')->storeAs('photos', $fileName, 'public');
		$patient->photo = $photoPath;
	}

	// echo $fileName; exit;

    $patient->name = $request->name;
    $patient->email = $request->email;
    $patient->patient_id = $request->patient_id;
    $patient->phone = $request->phone;
    $patient->doctor_id = $request->doctor_id;
    $patient->address = $request->address;
	$patient->branch_id = $request->branch_id;
    $patient->save();

    $detail = $patient->detail()->first() ?? new UserDetail(['user_id' => $patient->id]);

    $detail->dob = $request->dob;
    $detail->nationalid = $request->n_id;
    $detail->gender = $request->gender;
    $detail->blood_group = $request->blood_group;
    $detail->height = $request->height;
    $detail->weight = $request->weight;
    $detail->allergies = $request->allergies;
    $detail->medical_history = $request->medical_history;
    $detail->emergency_contact_person = $request->emergency_contact_person;
    $detail->emergency_contact = $request->emergency_contact;
    $detail->sms = $request->has('sms');

    $detail->occupation = $request->occupation;
    $detail->marital_status = $request->marital_status;
    $detail->alternate_phone = $request->alternate_phone;
    $detail->referred_by = $request->referred_by;
    $detail->case_plan_id = $request->case_plan_id;
    $detail->plan_valid_until = $request->plan_valid_until;

    $detail->save();
	
	if($request->redirect){
		return redirect($request->redirect);
	}
	return redirect()->route('admin.patient.index')->with('success', 'Patient updated successfully.');
    
}


     public function destroy($id)
        {
            try {
                $patient = User::findOrFail($id);
                if ($patient->photo) {
                    $photoPath = public_path('storage/' . str_replace('public/', '', $patient->photo));
                    if (file_exists($photoPath)) {
                        unlink($photoPath);
                    }
                }
            
                $patient->delete();
                return response()->json(['success' => true]);
            } catch (\Exception $e) {
                return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
            }
        }

    public function show(Request $request, $id)
    {
        $pageTitle = 'Patient Details';
        $patient = User::with('detail')->findOrFail($id);
        $patient_doctor = User::where('id', $patient->doctor_id)->pluck('name');
        return view('admin.patients.show', compact('patient','patient_doctor','pageTitle'));

    }
	
	
	private function hasPermission($permissionName) {
		$user = auth()->user();
		$role = $user?->role_custom;

		if (!$role) {
			return false;
		}
		return $role->permissions_custom()
			->where('name', $permissionName)
			->exists();
			dd($query->toSql(), $query->getBindings());
	}

    public function dashboard()
{
    // Fetch total appointments
    $totalAppointments = Appointment::count();

    // Fetch total patients (users with role 'patient')
    $totalPatients = User::where('role', 'patient')->count();

    // Fetch total case records (if you have this model)
    $totalCaseRecords = \App\Models\CaseRecord::count();

    // Fetch today's income (if you have Payment model)
    $todayIncome = \App\Models\Payment::whereDate('created_at', now())->sum('amount');

    // Fetch tomorrow's appointments
    $tomorrow = Carbon::tomorrow()->toDateString();
    $upcomingAppointments = Appointment::with(['patient', 'doctor'])
        ->whereDate('appointment_date', $tomorrow)
        ->get();

    return view('receptionist.dashboard.index', compact(
        'totalAppointments',
        'totalPatients',
        'totalCaseRecords',
        'todayIncome',
        'upcomingAppointments'
    ));
}
}
