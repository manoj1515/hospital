<?php

namespace App\Http\Controllers\Doctor;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\UserDetail;
use DataTables;
use App\Models\Hospital;
use App\Models\SubscriptionPackage;
use App\Models\Appointment;
use App\Models\VitalSign;
class PatientCOntroller extends Controller
{
   public function index(Request $request)
{
    $pageTitle = 'Patient List';
    $doctors = User::with('detail')->where('role', 'doctor')->get();

    if ($request->ajax()) {
        $hospitalId = auth()->user()->hospital_id;
        $departments = User::where('role', 'patient')
                           ->where('hospital_id', $hospitalId)
                           ->get();
        return DataTables::of($departments)
            ->addIndexColumn()
            ->addColumn('department_name', function ($user) {
                return $user->department_id ? $user->department->name : 'N/A';
            })
            ->addColumn('photo', function ($user) {
                if ($user->photo) {
                    return '<img src="' . asset('storage/' . $user->photo) . '" width="50px" height="50px" />';
                }
                return '-';
            })
            ->addColumn('action', function ($row) {
				
				$editBtn = '';
				
				if($this->hasPermission("edit_patients")){
					$editBtn = '<button class="btn btn-sm btn-primary edit-btn" data-id="' . $row->id . '">Edit</button>';
				}
				
				$deleteBtn='';
				if($this->hasPermission("delete_patients")){
					$deleteBtn = '<button class="btn btn-sm btn-danger delete-btn" data-id="' . $row->id . '">Delete</button>';
				}
				
				$medicalBtn='';
				if($this->hasPermission("view_medicine")){
					$medicalBtn = '<a href="' . route('doctor.patient.medical-history', $row->id) . '" class="btn btn-sm btn-info">View Details</a>';
				}
                
                $viewBtn = '<button class="btn btn-sm btn-secondary view-btn" data-id="' . $row->id . '">View</button>';
                
                

                return $editBtn . ' ' . $viewBtn . ' ' . $deleteBtn . ' ' . $medicalBtn;
            })
            ->rawColumns(['action', 'photo'])
            ->make(true);
    }

    return view('doctor.patients.patient_list', compact('doctors', 'pageTitle'));
}


   public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'dob' => 'nullable|date',
            'n_id' => 'nullable|string|max:20',
            'gender' => 'nullable|in:male,female',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'height' => 'nullable',
            'weight' => 'nullable',
            'allergies' => 'nullable|string',
            'medical_history' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'emergency_contact_person' => 'nullable|string|max:255',
            'doctor_id' => 'nullable|exists:users,id',
            'address' => 'nullable|string',
        ]);

        // Handle file upload
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('photos', 'public');
        }
    $hospitalId = auth()->user()->hospital_id;
   $hospital = Hospital::find($hospitalId);
   $subscriptionPackage = $hospital->subscription_package;
   $package = SubscriptionPackage::where('package_name', $subscriptionPackage)->first();
   
   if (!$package) {
    return redirect('doctor/doctor/')->with('error', 'Subscription package not found!');
}
   
   $doctorLimit = $package->patient_limit;
   $currentDoctorCount = User::where('role', 'doctor')
                          ->where('hospital_id', $hospitalId)
                          ->count();
		if ($currentDoctorCount >= $doctorLimit) {
    return redirect('doctor/doctor/')->with('error', 'Doctor limit reached for this subscription package.');
}
	
        // Create user
        $patient = new User();
        $patient->name = $request->name;
        $patient->email = $request->email;
        $patient->password = Hash::make($request->password);
        $patient->phone = $request->phone;
        $patient->photo = $photoPath;
        $patient->doctor_id = $request->doctor_id ?? null;
        $patient->address = $request->input('address');
	    $patient->address = $request->input('address');
		$patient->hospital_id= $hospitalId;
        $patient->role = 'patient';
        $patient->save();

        // Create user detail
        $detail = new UserDetail();
        $detail->user_id = $patient->id;
        $detail->dob = $request->dob ?? null;
        $detail->nationalid = $request->n_id ?? null;
        $detail->gender = $request->gender ?? null;
        $detail->blood_group = $request->blood_group ?? null;
        $detail->height = $request->height ?? null;
        $detail->weight = $request->weight ?? null;
        $detail->allergies = $request->allergies ?? null;
        $detail->medical_history = $request->medical_history ?? null;
        $detail->emergency_contact_person = $request->emergency_contact_person ?? null;
        $detail->emergency_contact = $request->emergency_contact ?? null;
        $detail->sms = $request->has('sms');
        $detail->save();

        return redirect()->back()->with('success', 'Patient registered successfully.');
    }

    public function edit(Request $request, $id)
    {
        $pageTitle = 'Edit Patient';
        $doctors = User::with('detail')->where('role','doctor')->get();
        $patient = User::with('detail')->findOrFail($id);
        return view('doctor.patients.edit', compact('patient','doctors','pageTitle'));
    }
    
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $id,
            'password' => 'nullable|min:6',
            'dob' => 'nullable|date',
            'n_id' => 'nullable|string|max:20',
            'gender' => 'nullable|in:male,female',
            'blood_group' => 'nullable|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'height' => 'nullable',
            'weight' => 'nullable',
            'allergies' => 'nullable|string',
            'medical_history' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'emergency_contact_person' => 'nullable|string|max:255',
            'emergency_contact' => 'nullable|string|max:20',
            'doctor_id' => 'nullable|exists:users,id',
            'address' => 'nullable|string',
        ]);

        $patient = User::findOrFail($id);

        // Handle photo replacement
        if ($request->hasFile('photo')) {
            // Delete old photo if exists
            if ($patient->photo && Storage::disk('public')->exists($patient->photo)) {
                Storage::disk('public')->delete($patient->photo);
            }

            // Store new photo
            $photoPath = $request->file('photo')->store('photos', 'public');
            $patient->photo = $photoPath;
        }

        // Update User
        $patient->name = $request->name;
        $patient->email = $request->email;
    
        $patient->phone = $request->phone;
        $patient->doctor_id = $request->doctor_id;
        $patient->address = $request->address;
        $patient->save();

        // Update or Create UserDetail
        $detail = $patient->detail()->first();
        if (!$detail) {
            $detail = new UserDetail();
            $detail->user_id = $patient->id;
        }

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
        $detail->save();

        return redirect()->route('doctor.patient.index')->with('success', 'Patient updated successfully.');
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
        return view('doctor.patients.show', compact('patient','patient_doctor','pageTitle'));

    }
	
	public function medicalHistory($id)
{
   $patient = User::with('detail')->findOrFail($id);
    
$appointments = Appointment::with(['doctor', 'visit', 'payment'])
        ->where('patient_id', $id)
        ->orderBy('appointment_date', 'desc')
        ->get();
    return view('doctor.patients.medical_history', compact('patient','appointments'));
}


public function patientAppointmentsAjax($id)
{
    $hospitalId = auth()->user()->hospital_id;

    $appointments = Appointment::with(['doctor', 'patient', 'visit', 'payment'])
        ->where('hospital_id', $hospitalId)
        ->where('patient_id', $id);

    return DataTables::of($appointments)
        ->addIndexColumn()
        ->addColumn('doctor', fn($a) => $a->doctor->name ?? '-')
        ->addColumn('patient', fn($a) => $a->patient->name ?? '-')
       ->addColumn('datetime', function ($a) {
    $date = \Carbon\Carbon::parse($a->appointment_date)->format('d-m-Y');
    return $date . ' ' . ($a->time_slot ?? '');
})
        ->addColumn('visit_type', fn($a) => $a->visit->name ?? '-')
        ->addColumn('description', fn($a) => $a->notes ?? '-')
        ->addColumn('amount', fn($a) => number_format($a->payment->amount ?? 0, 2))
        ->addColumn('bill_status', fn($a) => $a->payment->status ?? 'Unpaid')
        ->addColumn('action', function ($a) {
            return '<button class="btn btn-sm btn-info view-appointment" data-id="' . $a->id . '">
                        View
                    </button>';
        })
        ->rawColumns(['action'])
        ->make(true);
}



public function vitalSignsAjax($id)
{
    $hospitalId = auth()->user()->hospital_id;

    $vitals = VitalSign::where('patient_id', $id)
        ->whereHas('patient', function($q) use ($hospitalId) {
            $q->where('hospital_id', $hospitalId);
        });

    return DataTables::of($vitals)
        ->addIndexColumn()
       ->addColumn('datetime', fn($v) => optional($v->created_at)->format('d-m-Y h:i A') ?? '-')
        ->addColumn('heart_rate', fn($v) => $v->heart_rate ?? '-')
        ->addColumn('blood_pressure', function ($v) {
            return ($v->systolic_bp && $v->diastolic_bp) 
                ? "{$v->systolic_bp}/{$v->diastolic_bp}" 
                : '-';
        })
        ->addColumn('temperature', fn($v) => $v->temperature ?? '-')
        ->addColumn('oxygen_saturation', fn($v) => $v->oxygen_saturation ?? '-')
        ->addColumn('bmi', fn($v) => $v->bmi ?? '-')
        ->addColumn('height_weight', fn($v) => ($v->height_cm ?? '-') . ' cm / ' . ($v->weight_kg ?? '-') . ' kg')
        ->addColumn('action', function($v) {
            return '
                <button class="btn btn-sm btn-outline-info view-vital" data-id="' . $v->id . '">
                    View
                </button>
                <button class="btn btn-sm btn-outline-warning edit-vital" data-id="' . $v->id . '">
                    Edit
                </button>
                <button class="btn btn-sm btn-outline-danger delete-vital" data-id="' . $v->id . '">
                    Delete
                </button>
            ';
        })
        ->rawColumns(['action'])
        ->make(true);
}


	public function editVital($id)
	{
		$vital = VitalSign::findOrFail($id);
		return response()->json($vital);
	}

	public function storeVital(Request $request)
	{
		VitalSign::create($request->all());
		return response()->json(['success' => true]);
	}

	public function updateVital(Request $request, $id)
	{
		$vital = VitalSign::findOrFail($id);
		$vital->update($request->all());
		return response()->json(['success' => true]);
	}

	public function deleteVital($id)
	{
		VitalSign::destroy($id);
		return response()->json(['success' => true]);
	}

	public function showVital($id)
	{
		$vital = VitalSign::with('patient')->findOrFail($id);
		return view('doctor.patients.partials.vital_view', compact('vital'));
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
}
