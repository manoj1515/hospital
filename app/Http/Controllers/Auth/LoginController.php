<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Lead;
use Illuminate\Support\Facades\Validator;


class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }
	
	
	public function campaigning(Request $request,$source)
    {
		
		 $validator = Validator::make($request->query(), [
			'name'  => 'required|string|max:255',
			'email' => 'nullable|email|max:255',
			'phone' => 'required|string|max:20',
		]);

		if ($validator->fails()) {
			return response()->json([
				'status' => false,
				'errors' => $validator->errors(),
			], 422);
		}
		
		
		 Lead::create([
			'name'  => $request->query('name'),
			'email' => $request->query('email'),
			'phone' => $request->query('phone'),
			'source' => $source,
		]);

			return response()->json(['message' => 'Lead inserted from query string']);
    }

    public function login(Request $request)
    {
        // dd($request->all());
        $credentials = $request->only('email', 'password');
        if (Auth::attempt($credentials)) {
            // dd($credentials);
            $request->session()->regenerate();
            $role = Auth::user()->role;
            return match ($role) {
                'superadmin' => redirect()->route('superadmin.dashboard.index'),
                'admin' => redirect()->route('admin.dashboard.index'),
                'accountant' => redirect()->route('accountant.dashboard.index'),
                'doctor' => redirect()->route('doctor.dashboard.index'),
                'patient' => redirect()->route('patient.dashboard.index'),
                'receptionist' => redirect()->route('receptionist.dashboard.index'),
				'PRO' => redirect()->route('pro.dashboard.index'),
                'laboratorist' => redirect()->route('laboratorist.dashboard.index'),
                default => redirect()->route('home'),
            };
            session()->flash('success', 'Test message works!');
        }
        session()->flash('error', 'Invalid email or password');
        return view('auth.login');

    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}

