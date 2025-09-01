<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use App\Models\Lead;
use App\Models\User;
use App\Models\UserDetail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

class EnquiryController extends Controller
{
    public function index(Request $request)
    {
		 if ($request->ajax()) {
			$hospitalId = auth()->user()->hospital_id;
			$leads = Lead::where('source', 'Website')
						->where(function($query) {
							$query->where('status', 'pending')
								  ->orWhereNull('status');
						})
						->with('latest_enquiry')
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
					$editUrl = route('admin.enquiries.edit', $lead->id);
					$addEnquiryUrl = route('admin.enquiries.create', ['lead_id' => $lead->id]);
					$deleteUrl = route('admin.leads.delete', $lead->id);

					return '
						<a href="' . $editUrl . '" class="btn btn-sm btn-primary">Edit</a>
						<a href="' . $deleteUrl . '" class="btn btn-sm btn-danger">Delete</a> 
					';
				})
				->rawColumns(['action'])
				->make(true);
		}
		$title  = "All leads";
		$route  =route('admin.enquiries.index');
        return view('admin.leads.index',compact('title','route'));
    }
	
	public function index2(Request $request)
    {
		 
		 $enquiries = Enquiry::with('lead')->latest()->get();
		 
		  
		 
		  
		  
        if ($request->ajax()) {
			$hospitalId = auth()->user()->hospital_id;

			$enquiries = Enquiry::with('lead')->latest()->get();

			return datatables()->of($enquiries)
				->addIndexColumn()
				->addColumn('name', fn($enquiry) => $enquiry->lead->name ?? '-') 
				->addColumn('phone', fn($enquiry) => $enquiry->lead->phone ?? '-') 
				->addColumn('remark', fn($enquiry) => strip_tags($enquiry->remark) ?? '-')
				->addColumn('status', fn($enquiry) => ucfirst($enquiry->status ?? '-'))
				->addColumn('followup_date', fn($enquiry) => ucfirst($enquiry->followup_date ?? '-'))
				 
				->addColumn('created_at', fn($enquiry) =>
					optional($enquiry->created_at)->format('d-m-Y') ?? '-'
				)
				->addColumn('action', function ($enquiry) {
					$editUrl = route('admin.enquiries.edit', $enquiry->id); 
					return '<a href="' . $editUrl . '" class="btn btn-sm btn-primary">Edit</a>';
				})
				->rawColumns(['action'])
				->make(true);
		}


        return view('admin.enquiries.index');
    }
	
	
	
	public function create()
    {
        //
		$title = "Create enquiry ";
		return view('admin.leads.create', compact('title')); 
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
	{
		// Validate input
		$request->validate([
			'name'   => 'required|string|max:191',
			'email'  => 'nullable|email|max:191',
			'phone'  => 'nullable|string|max:20',
			'source' => 'required|in:Facebook,Instagram,Website',
			'comments' => 'nullable', // Optional: include if needed
		]);

		// Create new lead
		$lead = new Lead();
		$lead->name          = $request->name;
		$lead->email         = $request->email;
		$lead->phone         = $request->phone;
		$lead->source        = $request->source;
		$lead->comments = $request->comments ?? null;

		$lead->save();
		// Redirect to listing page
		return redirect()->route('admin.enquiries.index')
			->with('success', 'Enquiry created successfully.');
	}
	
	

    public function creates(Request $request)
    {
        $leadId = $request->query('lead_id');
		$lead = Lead::findOrFail($leadId);
        return view('admin.enquiries.create', compact('lead'));
    }

    public function stores(Request $request)
    {
		 
        // Validate incoming request
		$request->validate([
			'lead_id' => 'required|exists:leads,id',
			'status' => 'required|in:Pending,Contacted,Not Interested,Visit Scheduled',
			'remark' => 'nullable|string',
			'followup_date' => 'nullable|date',
		]);

		// Find the enquiry
		$enquiry = Enquiry::findOrFail($id);

		// Update enquiry fields
		$enquiry->lead_id = $request->lead_id;
		$enquiry->status = $request->status;
		$enquiry->remark = $request->remark;
		$enquiry->followup_date = $request->followup_date;
		$enquiry->save();

		// Redirect or return response
		return redirect()->route('admin.enquiries.index')
						 ->with('success', 'Enquiry updated successfully.');
    }

    public function show($id)
    {
        $enquiry = Enquiry::with('lead')->findOrFail($id);
        return view('admin.enquiries.show', compact('enquiry'));
    }

    public function edit($id)
    {
        //$enquiry = Enquiry::findOrFail($id);
        $lead = Lead::findOrFail($id);
		// echo $lead->status; exit;
        return view('admin.enquiries.edit', compact('lead'));
    }

    public function update(Request $request, $id)
    {
        $enquiry = Lead::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,confirm',
            'followup_date' => 'nullable|date',
        ]);
        $enquiry->update($request->only(['status', 'remark', 'followup_date', 'notes', 'status']));
        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry updated');
    }

    public function destroy($id)
    {
        Enquiry::findOrFail($id)->delete();
        return redirect()->route('admin.enquiries.index')->with('success', 'Enquiry deleted');
    }

    // Optional custom filters
    public function filterByStatus($status)
    {
        $enquiries = Enquiry::where('status', $status)->get();
        return view('admin.enquiries.index', compact('enquiries'));
    }

    public function byLead($lead_id)
    {
        $enquiries = Enquiry::where('lead_id', $lead_id)->get();
        return view('admin.enquiries.index', compact('enquiries'));
    }
}
