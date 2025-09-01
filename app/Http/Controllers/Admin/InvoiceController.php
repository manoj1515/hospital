<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\User;
use App\Models\CasePlan;
use App\Models\CaseRecord;
use Illuminate\Support\Str;
use DB;

class InvoiceController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $hospitalId = auth()->user()->hospital_id;

            $invoices = Invoice::with(['patient'])
                ->whereHas('patient', function ($q) use ($hospitalId) {
                    $q->where('hospital_id', $hospitalId);
                });

            return datatables()->of($invoices)
                ->addIndexColumn()
				->addColumn('action', function ($inv) {
                    $editUrl = route('admin.invoices.edit', $inv->id);
                    return '
					<a href="' . $editUrl . '" class="btn btn-sm btn-primary">Edit</a>
					<a  onclick="printReceipt('.$inv->id.')" class="btn btn-sm btn-primary">
						<svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
							 viewBox="0 0 24 24" fill="none" stroke="currentColor"
							 stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"
							 aria-hidden="true" role="img">
						  <rect x="6" y="3" width="12" height="6" rx="1"/>
						  <rect x="4" y="7" width="16" height="10" rx="2"/>
						  <circle cx="7" cy="12" r="1"/>
						  <rect x="7" y="14" width="10" height="7" rx="1"/>
						</svg>
					</a>
					';
                })
                ->addColumn('patient_name', fn($inv) => $inv->patient->name ?? '-')
                ->addColumn('invoice_date', fn($inv) => optional($inv->invoice_date)->format('d-M-Y'))
                ->addColumn('invoice_type', fn($inv) => ucfirst($inv->invoice_type))
                ->addColumn('total_amount', fn($inv) => '₹ ' . number_format($inv->total_amount, 2))
                ->addColumn('grand_total', fn($inv) => '₹ ' . number_format($inv->grand_total, 2))
                ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.invoices.index');
    }

    public function create()
    {
        $patients = User::where('role', 'patient')->where('hospital_id', auth()->user()->hospital_id)->get();
        return view('admin.invoices.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id'    => 'required|exists:users,id',
            'case_id'       => 'required|exists:case_records,id',
           
        ]);

        Invoice::create([
            'invoice_number' => 'INV-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'patient_id'     => $request->patient_id,
            'case_id'        => $request->case_id,
            'invoice_type'   => $request->invoice_type,
            'invoice_date'   => $request->invoice_date,
            'due_date'       => null,
            'items'          => null,
            'total_amount'   => $request->total_amount,
            'discount'       => $request->discount ?? 0,
            'tax'            => $request->tax ?? 0,
            'grand_total'    => $request->grand_total,
            'payment_status' => 'Pending',
            'created_by'     => auth()->id(),
        ]);

        return redirect()->route('admin.invoices.index')->with('success', 'Invoice created successfully.');
    }

    public function edit($id)
    {
        $invoice = Invoice::findOrFail($id);
        $patients = User::where('role', 'patient')->where('hospital_id', auth()->user()->hospital_id)->get();
        $cases = CaseRecord::where('hospital_id', auth()->user()->hospital_id)->get();

        return view('admin.invoices.edit', compact('invoice', 'patients', 'cases'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'patient_id'    => 'required|exists:users,id',
            'case_id'       => 'required|exists:case_records,id',
            'invoice_type'  => 'required|string',
            'invoice_date'  => 'required|date',
            'total_amount'  => 'required|numeric',
            'tax'           => 'nullable|numeric',
            'discount'      => 'nullable|numeric',
            'grand_total'   => 'required|numeric',
        ]);

        $invoice = Invoice::findOrFail($id);
        $invoice->update([
            'patient_id'     => $request->patient_id,
            'case_id'        => $request->case_id,
            'invoice_type'   => $request->invoice_type,
            'invoice_date'   => $request->invoice_date,
            'total_amount'   => $request->total_amount,
            'discount'       => $request->discount ?? 0,
            'tax'            => $request->tax ?? 0,
            'grand_total'    => $request->grand_total,
        ]);

        return redirect()->route('admin.invoices.index')->with('success', 'Invoice updated successfully.');
    }

    public function getCases($patientId)
    {
		$user = User::with('detail')->where("id", $patientId)->first();
		$branch = DB::table("branches")->where("id", $user->branch_id)->first();
		$case_plan = DB::table("case_plans")->where("id", $user->detail->case_plan_id)->first();

		$cases = CaseRecord::where('patient_id', $patientId)->get(['id']);

		$invoice_bill = DB::table("invoices")
			->where('patient_id', $patientId)
			->sum('grand_total');

		$expiryDate = date(
			"d M Y",
			strtotime($case_plan->created_at . " +{$case_plan->duration}")
		);

		$plan_details = [
			"name"    => $case_plan->plan_name,
			"expiry"  => $expiryDate,
			"balance" => $case_plan->changes - $invoice_bill
		];

		return response()->json([
			"cases"        => $cases,
			"branch"       => $branch->name,
			"plan_details" => $plan_details
		]);

    }

    public function getCaseInfo($caseId)
    {
        $case = CaseRecord::with('patient.detail')->findOrFail($caseId);
        $patient = $case->patient;
        $detail = $patient->detail;

        return response()->json([
            'hospital_name'   => $detail->hospital_name ?? '',
            'hospital_branch' => $detail->branch_name ?? '',
            'hospital_logo'   => asset('uploads/' . $detail->hospital_logo),
            'plan_name'       => $detail->plan_name ?? '',
            'plan_expiry'     => optional($detail->plan_expiry_date)->format('d-m-Y') ?? '',
            'case_date'       => optional($case->created_at)->format('d-m-Y') ?? '',
            'patient_name'    => $patient->name,
            'patient_phone'   => $patient->phone,
            'patient_address' => $detail->address ?? '',
        ]);
    }
}
