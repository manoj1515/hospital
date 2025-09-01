<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Department;
use App\Models\Branch;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;
use App\Models\Service;
use App\Models\Hospital;

use App\Models\SubscriptionPackage;
class DoctorController extends Controller
{
 public function index(Request $request)
{
    $pageTitle = 'List of Doctors';
    $branches = Branch::all();

    if ($request->ajax()) {
        $doctors = User::with('branch')
            ->where('role', 'doctor')
            ->where('hospital_id', auth()->user()->hospital_id)
            ->get();

        return DataTables::of($doctors)
            ->addIndexColumn()
            ->addColumn('branch_name', function ($user) {
                return $user->branch_id ? $user->branch->name : 'N/A';
            })
            ->addColumn('photo', function ($user) {
                if ($user->photo && \Storage::disk('public')->exists($user->photo)) {
                    return '<img src="' . asset('storage/app/public/' . $user->photo) . '" width="50" height="50" class="rounded-circle" />';
                }
                return '<span class="text-muted">-</span>';
            })
            ->addColumn('action', function ($row) {
                $photoUrl = $row->photo && \Storage::disk('public')->exists($row->photo)
                    ? asset('storage/app/public/' . $row->photo)
                    : '';
                $signatureUrl = $row->sign && \Storage::disk('public')->exists($row->sign)
                    ? asset('storage/app/public/' . $row->sign)
                    : '';
                $branchName = $row->branch ? $row->branch->name : 'N/A';

                $editUrl = route('admin.doctor.edit', $row->id);

                return '
                    <a href="' . $editUrl . '" class="btn btn-sm btn-outline-primary me-1" title="Edit">
                        <i class="bi bi-pencil-square"></i>
                    </a>

                    <button class="btn btn-sm btn-outline-info me-1 view-btn" title="View"
                        data-id="' . $row->id . '"
                        data-name="' . e($row->name) . '"
                        data-email="' . e($row->email) . '"
                        data-phone="' . e($row->phone) . '"
                        data-address="' . e($row->address) . '"
                        data-branch_id="' . e($branchName) . '"
                        data-description="' . e(strip_tags($row->description)) . '"
                        data-photo="' . $photoUrl . '"
                        data-signature="' . $signatureUrl . '"
                        data-bs-toggle="modal"
                        data-bs-target="#doctorDetailModal">
                        <i class="bi bi-eye"></i>
                    </button>

                    <button class="btn btn-sm btn-outline-danger delete-btn" title="Delete" 
                        data-id="' . $row->id . '">
                        <i class="bi bi-trash"></i>
                    </button>
                ';
            })
            ->rawColumns(['photo', 'action'])
            ->make(true);
    }

    return view('admin.doctors.index', compact('pageTitle', 'branches'));
}


    public function create(){
         $pageTitle = 'Add New Doctor';
         $department = Branch::get();
        return view('admin.doctors.create',compact('department','pageTitle'));
    }

    public function store(Request $request){ 
       $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:255',
            'password' => 'required|string|min:6',
            'phone' => 'required|digits_between:10,15',
            'description' => 'nullable|string',
            'department' => 'required|string',
           
        ]);
        $photoPath = null;
        $signaturePath = null;
        if ($request->hasFile('photo')) {
           $photoPath = $request->file('photo')->store('photos', 'public');
        }

        if ($request->hasFile('signature')) {
            $signaturePath = $request->file('signature')->store('signatures', 'public');
        }
        try {
			if (auth()->check()) { 
			   $hospitalId = auth()->user()->hospital_id;
			   $hospital = Hospital::find($hospitalId);     
			   $subscriptionPackage = $hospital->subscription_package;

			   $package = SubscriptionPackage::where('id', $subscriptionPackage)->first();
			   
			   if (!$package) {
			   return redirect('admin/doctor/')->with('error', 'Subscription package not found!');
			}

   $doctorLimit = $package->doctor_limit;
   $currentDoctorCount = User::where('role', 'doctor')
                          ->where('hospital_id', $hospitalId)
                          ->count();
		if ($currentDoctorCount >= $doctorLimit) {
			return redirect('admin/doctor/')->with('error', 'Doctor limit reached for this subscription package.');
		}
				$servicesString = $request->has('services') 
			? implode(',', $request->services) 
			: null;		  
					  
				 User::create([
					'name' => $request->name,
					'email' => $request->email,
					'password' => Hash::make($request->password),
					'phone' => $request->phone,
					'address' => $request->address,
					'branch_id' => $request->department,
					'description' => $request->description,
					'photo' => $photoPath, 'hospital_id' =>$hospitalId,
					'sign' => $signaturePath,'services_id' => $servicesString, 
					'role' => 'doctor','is_super_admin'=>0]); 
		} else {
		   

		}
   
    
         return redirect('admin/doctor/')->with('success', 'Doctor added successfully!');
        } catch (Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }

     }
public function edit($id)
{
    $doctor = User::findOrFail($id);
 ;
    $services = Service::all(); 

 $department = Branch::where('hospital_id', auth()->user()->hospital_id)->get();

    $selectedServices = $doctor->services_id 
        ? explode(',', $doctor->services_id) 
        : [];

    return view('admin.doctors.edit', compact('doctor', 'department', 'services', 'selectedServices'));
}
     public function update(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255',
        'address' => 'required|string|max:255',
        'password' => 'nullable|string|min:6',
        'phone' => 'required|digits_between:10,15',
        'description' => 'nullable|string',
        'department' => 'required|string',
        'signature' => 'nullable|mimes:jpg,jpeg,png|max:2048',
        'photo' => 'nullable|mimes:jpg,jpeg,png|max:2048',
    ]);

    try {
        $doctor = User::findOrFail($id);

        // Update basic info
        $doctor->name = $request->name;
        $doctor->email = $request->email;
        $doctor->phone = $request->phone;
        $doctor->address = $request->address;
        $doctor->branch_id = $request->department;
        $doctor->description = $request->description;

        // Password update if filled
        if ($request->filled('password')) {
            $doctor->password = Hash::make($request->password);
        }

        // Handle photo
        if ($request->hasFile('photo')) {
            if ($doctor->photo && Storage::disk('public')->exists($doctor->photo)) {
                Storage::disk('public')->delete($doctor->photo);
            }
            $doctor->photo = $request->file('photo')->store('photos', 'public');
        }

        // Handle signature
        if ($request->hasFile('signature')) {
            if ($doctor->sign && Storage::disk('public')->exists($doctor->sign)) {
                Storage::disk('public')->delete($doctor->sign);
            }
            $doctor->sign = $request->file('signature')->store('signatures', 'public');
        }

        // Convert services[] to comma-separated string
        $doctor->services_id = $request->has('services')
            ? implode(',', $request->services)
            : null;

        // Keep existing hospital_id, role, etc.
        // is_super_admin stays untouched unless needed

        $doctor->save();

        return redirect()->route('admin.doctor.index')->with('success', 'Doctor updated successfully.');

    } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
        return redirect()->back()->with('error', 'Doctor not found.');
    } catch (\Exception $e) {
        return redirect()->back()->with('error', 'Error: ' . $e->getMessage());
    }
}


    public function destroy($id)
    {
        try {
            $doctor = User::findOrFail($id);
            if ($doctor->photo) {
                $photoPath = public_path('storage/' . str_replace('public/', '', $doctor->photo));
                if (file_exists($photoPath)) {
                    unlink($photoPath);
                }
            }
            if ($doctor->sign) {
                $signPath = public_path('storage/' . str_replace('public/', '', $doctor->sign));
                if (file_exists($signPath)) {
                    unlink($signPath);
                }
            }
            $doctor->delete();
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }
    
public function getServicesByDepartment(Request $request)
{
    $request->validate([
        'department_id' => 'required|integer|exists:departments,id'
    ]);

    $services = Service::where('department_id', $request->department_id)
                       ->select('id', 'name')
                       ->orderBy('name')
                       ->get();

    return response()->json($services);
}
}
