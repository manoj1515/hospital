<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lead;
use App\Models\User;
use App\Models\UserDetail;
use App\Models\Appointment;
use DB;
use Hash;

class LeadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
		
        if ($request->ajax()) {
			$hospitalId = auth()->user()->hospital_id;
			$leads = Lead::where("status", "confirm")
			->latest()
			->get();


			return datatables()->of($leads)
				->addIndexColumn()
				->addColumn('name', fn($lead) => $lead->name ?? '-')
				->addColumn('email', fn($lead) => $lead->email ?? '-')
				->addColumn('phone', fn($lead) => $lead->phone ?? '-')
				->addColumn('source', fn($lead) => ucfirst($lead->source ?? '-'))
				->addColumn('followup_date', fn($lead) => ucfirst($lead->latest_enquiry?->followup_date ?? '-'))
				 
				->addColumn('created_at', fn($lead) => optional($lead->created_at)->format('d-M-Y h:i A'))
				->addColumn('action', function ($lead) {
					$editUrl = route('admin.leads.edit', $lead->id);
					$addEnquiryUrl = route('admin.enquiries.create', ['lead_id' => $lead->id]);
					// $makeAppointment = route('admin.leads.make_appointment', ['lead_id' => $lead->id]);
					$deleteUrl = route('admin.leads.delete', $lead->id);
					$buttons='
						<a class="btn btn-sm btn-success" onclick="openPop(this)" data-id="'.$lead->id.'" data-name="'.$lead->name.'" data-mobile="'.$lead->phone.'">Make Appointment</a>
						<a href="' . $editUrl . '" class="btn btn-sm btn-primary">Edit</a>
						<a href="' . $deleteUrl . '" class="btn btn-sm btn-danger">delete</a>
						 
					';
					if($lead->is_booked == 1){
						$buttons='
						<a class="btn btn-sm btn-warning" >Booked</a>
						 
					';
					}
					return $buttons;
				})
				->rawColumns(['action'])
				->make(true);
		}

        $title  = "All leads";
        $route  =route('admin.leads.index');

        return view('admin.leads.index',compact('title','route'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
		$title = "Create lead";
		return view('admin.leads.create', compact('title')); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
	{
		// echo "<pre>"; print_r($request->all()); exit;
		$request->validate([
			'name'   => 'required|string|max:191',
			'gender'   => 'required',
			'city'   => 'required',
			'pincode'   => 'required',
			'plan_id'   => 'required',
			'email'  => 'nullable|email|max:191',
			'phone'  => 'nullable|string|max:20',
			'source' => 'required|in:Facebook,Instagram,Website',
			'comments' => 'nullable',
		]);

		// Create new lead
		$lead = new Lead();
		$lead->name          = $request->name;
		$lead->email         = $request->email;
		$lead->phone         = $request->phone;
		$lead->source        = $request->source;
		
		$lead->gender        = $request->gender;
		$lead->city        = $request->city;
		$lead->pincode        = $request->pincode;
		$lead->occupation        = $request->occupation;
		$lead->dob        = date("Y-m-d", strtotime($request->dob));
		$lead->source        = $request->source;
		$lead->plan_id        = $request->plan_id;
		$lead->status        = "confirm";
		$lead->marital_status        = $request->marital_status;
		$lead->comments = $request->comments ?? null;

		$lead->save();

		// Redirect to listing page
		return redirect()->route('admin.leads.index')
			->with('success', 'Lead created successfully.');
	}
	
	
    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $lead = Lead::findOrFail($leadId);
		return view('admin.leads.edit', compact('lead'));
    }
	
	
    public function seen(string $id)
	{
		Lead::where('id', $id)->update(['seen' => 1]);
		echo "Ok";exit;
	
	}public function admin_seen(string $id)
	{
		Lead::where('email', $id)->update(['admin_seen' => 1]);
		echo "Ok";exit;
	}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
         $lead = Lead::findOrFail($id);
		 return view('admin.leads.edit', compact('lead')); 
    }
	
	public function delete(string $id)
	{
		$lead = Lead::findOrFail($id);
		$lead->delete();
		return back()->with('success', 'Lead deleted successfully.');

	}


    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
		$request->validate([
			'name'   => 'required|string|max:191',
			'email'  => 'nullable|email|max:191',
			'phone'  => 'nullable|string|max:20',
			'source' => 'required|in:Facebook,Instagram,Website',
		]);

		$lead = Lead::findOrFail($id);

		$lead->name   = $request->name;
		$lead->email  = $request->email;
		$lead->phone  = $request->phone;
		$lead->source = $request->source;
		
		
		$lead->gender = $request->gender;
		$lead->city = $request->city;
		$lead->pincode = $request->pincode;
		$lead->occupation = $request->occupation;
		$lead->dob = $request->dob;
		$lead->marital_status = $request->marital_status;
		$lead->plan_id = $request->plan_id;
		$lead->marital_status = $request->marital_status;
		
		$lead->comments = $request->comments ?? null;

		$lead->save();

		// Redirect back or to listing page
		return back()->with('success', 'Lead updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
	
	
	public function make_appointment(Request $request)
	{
		// echo "<pre>"; print_r($request->all()); exit;
		$lead_id = $request->lead_id;
		DB::beginTransaction();
		try {
			$auth = auth()->user();
			$lead = Lead::findOrFail($lead_id);

			$user = User::where("email", $lead->email)->first();

			if (!$user) {
				$user = new User();
				$user->name        = $lead->name;
				$user->role        = "patient";
				$user->email       = $lead->email;
				$user->phone       = $lead->phone;
				$user->branch_id   = $auth->branch_id;
				$user->hospital_id = $auth->hospital_id;
				$user->password    = Hash::make($lead->phone);
				$user->save();

				// create user details
				$user_details = new UserDetail();
				if ($lead->plan_id) {
					$plan = DB::table("case_plans")->where("id", $lead->plan_id)->first();
					$expireDate = date("Y-m-d", strtotime("+1 month"));
					$user_details->case_plan_id      = $lead->plan_id;
					$user_details->plan_valid_until  = $expireDate;
					$user_details->marital_status    = $lead->marital_status == "unmarried" ? "Single" : "Married";
				}

				$user_details->dob     = $lead->dob;
				$user_details->user_id = $user->id;
				$user_details->save();
			}
			
			/**/
			
			$hospitalId = auth()->user()->hospital_id;
			$payNow = $request->input('pay_now', 0); 
			$data = [];
			$data['patient_id'] = $user->id;
			$data['doctor_id'] = $request->doctor_id;
			$data['hospital_id'] = $hospitalId;
			$data['appointment_date'] = $request->appointment_date;
			$data['time_slot'] = $request->time_slot;
			$data['visit_charges'] = $request->visit_charges;
			$data['total_amount'] = $request->total_amount;
			$data['discount'] = $request->discount;
			$data['visit_type'] = $request->visit_type;
			$data['status'] = $request->status;
			$data['notes'] = $request->notes;
			$appointment = Appointment::create($data);
			
			
			Lead::where("id", $lead_id)->update(["is_booked" => 1]);
			
			DB::commit();
			// $redirect = "/admin/appointment/create?user_id=" . $user->id;
			// return redirect("/admin/patient/edit/" . $user->id . "?redirect=" . $redirect);
			return redirect()->back();

		} catch (\Exception $e) {
			DB::rollBack();
			throw $e;
		}
	}
	
	
}
