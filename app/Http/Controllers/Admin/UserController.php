<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Department;
use App\Models\User;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\DataTables;
use App\Models\Role;
use App\Models\Branch;
class UserController extends Controller
{
public function index(Request $request)
{
    $pageTitle = 'List of Users';

    $department = Branch::where('hospital_id', auth()->user()->hospital_id)->get();
    $roles = Role::where('hospital_id', auth()->user()->hospital_id)->get();

    if ($request->ajax()) {
        $users = User::with(['role', 'branch'])
            ->whereHas('role', function ($query) {
                $query->whereIn('name', [
                    'PRO',
                    'receptionist',
                    'accountant',
                    'laboratorist',
                    'pharmacist',
                    'nurse'
                ]);
            })
            ->where('hospital_id', auth()->user()->hospital_id)
            ->whereNull('is_super_admin')
            ->get();

        return DataTables::of($users)
            ->addIndexColumn()
            ->addColumn('branch_name', function ($user) {
                return optional($user->branch)->name ?? 'N/A';
            })
            ->addColumn('role_name', function ($user) {
                return optional($user->role)->name ?? 'N/A';
            })
            ->addColumn('photo', function ($user) {
                return $user->photo 
                    ? '<img src="' . asset('storage/' . $user->photo) . '" width="50px" height="50px" />' 
                    : '-';
            })
            ->addColumn('action', function ($user) {
                return '
                    <button class="btn btn-sm btn-primary edit-btn" 
                        data-id="' . $user->id . '" 
                        data-name="' . e($user->name) . '" 
                        data-email="' . e($user->email) . '" 
                        data-phone="' . e($user->phone) . '" 
                        data-address="' . e($user->address) . '" 
                        data-branch_id="' . $user->branch_id . '" 
                        data-role_id="' . e($user->role_id) . '" 
                        data-description="' . e($user->description) . '" 
                        data-photo="' . asset('storage/' . $user->photo) . '">
                        Edit</button>
                    <button class="btn btn-sm btn-danger delete-btn" data-id="' . $user->id . '">Delete</button>
                ';
            })
            ->rawColumns(['action', 'photo'])
            ->make(true);
    }

    return view('admin.users.index', compact('roles', 'department', 'pageTitle'));
}



    public function store(Request $request){
       $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'address' => 'required|string|max:255',
            'password' => 'required|string|min:6',
            'phone' => 'required|digits_between:10,15',
            'description' => 'nullable|string',
           
           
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
			
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'branch_id' => $request->department,
            'description' => $request->description,
            'photo' => $photoPath,
            'hospital_id' => auth()->user()->hospital_id  ,
            'role' => 'doctor',
			'role_id' => $request->role,
			'is_super_admin' => 0,
        ]);
         return redirect('admin/users/')->with('success', 'User added successfully!');
        } catch (Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }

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
        ]);
        try {
            
            $doctor = User::findOrFail($id);
            $doctor->name = $request->name;
            $doctor->email = $request->email;
            $doctor->phone = $request->phone;
            $doctor->address = $request->address;
            $doctor->branch_id = $request->department;
            if ($request->filled('password')) {
            $doctor->password = Hash::make($request->password);
            }
            if ($request->hasFile('photo')) {
            if ($doctor->photo) {
                $oldPhotoPath = public_path('storage/' . str_replace('public/', '', $doctor->photo));
                if (file_exists($oldPhotoPath)) {
                    unlink($oldPhotoPath);
                }
            }
            $photoPath = $request->file('photo')->store('photos', 'public');;
            $doctor->photo = $photoPath;
            }

            if ($request->hasFile('signature')) {
                if ($doctor->sign) {
                    $oldSignaturePath = public_path('storage/' . str_replace('public/', '', $doctor->sign));
                    if (file_exists($oldSignaturePath)) {
                        unlink($oldSignaturePath);
                    }
                }

                $signaturePath = $request->file('signature')->store('signatures', 'public');;
                $doctor->sign = $signaturePath;
            }

            $doctor->description = $request->description;
			print_r($doctor); die();
            $doctor->save();

            return redirect()->back()->with('success', 'Doctor updated successfully.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Doctor not found.');
        } catch (Exception $e) {
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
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
    
//////staff managemnt///



public function storeStaff(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email',
        'address' => 'required|string|max:255',
        'password' => 'required|string|min:6|confirmed',
        'phone' => 'required|digits_between:10,15',
        'description' => 'nullable|string',
        
        
        'photo' => 'nullable|mimes:jpg,jpeg,png|max:2048',
        'role' => 'required|exists:roles,id',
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
        $hospitalId = auth()->user()->hospital_id;
        $role = Role::where('id', $request->role)
                    ->where('hospital_id', $hospitalId)
                    ->firstOrFail();
        $roleName = $role->name;

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'phone' => $request->phone,
            'address' => $request->address,
            'branch_id' => $request->department,
            'description' => $request->description,
            'photo' => $photoPath,
            'signature' => $signaturePath,
            'hospital_id' => $hospitalId,
            'role' => $roleName,
            'role_id' => $request->role,
            'is_super_admin' => 0,
        ]);

        return response()->json(['success' => true]);
    } catch (Exception $e) {
        return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
}
public function fetchUserDataForEdit($userId)
{
    
    $user = User::with(['department', 'role'])
                ->where('hospital_id', auth()->user()->hospital_id)
                ->where('id', $userId)  
                ->firstOrFail();  
 $branches = Branch::where('hospital_id', auth()->user()->hospital_id)->get();
    
    $roles = Role::all();

    return response()->json([
        'success' => true,
        'html' => view('admin.users.edit-modal', compact('user', 'roles','branches'))->render()  
    ]);
}


public function updateStaff(Request $request, $id)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . $id,
        'address' => 'required|string|max:255',
        'phone' => 'required|digits_between:10,15',
        'role' => 'required|exists:roles,id',
    ]);

    try {
        $user = User::findOrFail($id);

        $photoPath = $user->photo;
        $signaturePath = $user->signature;

        if ($request->hasFile('photo')) {
            if ($photoPath) Storage::delete('public/' . $photoPath);
            $photoPath = $request->file('photo')->store('photos', 'public');
        }

        if ($request->hasFile('signature')) {
            if ($signaturePath) Storage::delete('public/' . $signaturePath);
            $signaturePath = $request->file('signature')->store('signatures', 'public');
        }

        $role = Role::findOrFail($request->role);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->phone = $request->phone;
        $user->address = $request->address;
        $user->description = $request->description;
        $user->role = $role->name;
        $user->role_id = $request->role;
        $user->branch_id = $request->department;

        if ($request->password) {
            $user->password = Hash::make($request->password);
        }

        $user->photo = $photoPath;
       

        $user->save();
        // return response()->json(['success' => true]);
		
        // return redirect()->route('admin.users.index')->with('success', 'User Updated Successfully!');
		session()->put('success', 'User Updated Successfully!');
		return redirect()->route('admin.users.index');
		
    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
        ]);
    }
}



// Show profile edit form
    public function editprofile()
    {
        $user = auth()->user(); // logged-in user
        return view('admin.users.profile', compact('user'));
    }

    // Handle profile update
    public function updateprofile(Request $request)
    {
        $user = auth()->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'password' => 'nullable|min:6|confirmed',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'signature' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

       
        $user->fill($request->only(['name', 'email', 'phone', 'address', 'description']));

       
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

      
        if ($request->hasFile('photo')) {
            if ($user->photo && Storage::exists('public/profile_photos/' . $user->photo)) {
                Storage::delete('public/profile_photos/' . $user->photo);
            }
            $filename = time() . '_photo.' . $request->photo->extension();
            $request->photo->storeAs('public/profile_photos', $filename);
            $user->photo = $filename;
        }


        if ($request->hasFile('signature')) {
            if ($user->signature && Storage::exists('public/profile_photos/' . $user->signature)) {
                Storage::delete('public/profile_photos/' . $user->signature);
            }
            $filename = time() . '_sign.' . $request->signature->extension();
            $request->signature->storeAs('public/profile_photos', $filename);
            $user->signature = $filename;
        }

        $user->save();

        return redirect()->route('admin.profile.edit')->with('success', 'Profile updated successfully.');
    }
}
