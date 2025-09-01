<?php

namespace App\Http\Controllers\Admin\Patient;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CaseRecord;
use App\Models\User;
use App\Models\Symptom;
use App\Models\Treatment;
use App\Models\Advice;
use App\Models\Diagnosis;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;

class CasesController extends Controller
{
public function index(Request $request)
{
         $pageTitle = 'Cases List';
        if ($request->ajax()) {
           $data = CaseRecord::with(['patient'])
			->where('report', 0)
			->latest()
			->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('patient', fn($row) => $row->patient->name ?? 'N/A')
                ->addColumn('action', fn($row) => '
                    <a href="' . route('admin.patient.cases.edit', $row->id) . '" class="btn btn-sm btn-primary">Edit</a>
                    <button data-id="'.$row->id.'" class="deleteBtn btn btn-sm btn-danger">Delete</button>
                ')
                ->rawColumns(['action'])
                ->make(true);
        }
        return view('admin.patients.case-records.list', compact('pageTitle'));
    }




    public function create(){
        $pageTitle = 'Add Cases';
        $hospitalId = auth()->user()->hospital_id;
		$patients = User::where('role', 'patient')->where('hospital_id', $hospitalId)->get();$doctors  = User::where('role', 'doctor')->where('hospital_id', $hospitalId)->get();
		$symptoms = Symptom::where('hospital_id', $hospitalId)->get();
		$treatments = Treatment::where('hospital_id', $hospitalId)->get();
		$advices = Advice::where('hospital_id', $hospitalId)->get();
		$diagnoses = Diagnosis::where('hospital_id', $hospitalId)->get();
        return view('admin.patients.case-records.create', compact('doctors','patients','symptoms','diagnoses','advices','treatments','pageTitle'));
    }



public function caseReport(Request $request)
{
    $pageTitle = 'Case Reports';
    if ($request->ajax()){
        $hospitalId = auth()->user()->hospital_id;

        $data = CaseRecord::with(['patient', 'doctor'])
            ->where('report', 1)
            ->whereHas('patient', function ($query) use ($hospitalId) {
                $query->where('hospital_id', $hospitalId);
            })
            ->latest()
            ->get();

        return DataTables::of($data)
            ->addIndexColumn()
            ->addColumn('patient', fn($row) => $row->patient->name ?? 'N/A')
            ->addColumn('doctor', fn($row) => $row->doctor->name ?? 'N/A')
            ->addColumn('action', function ($row) {
                return '
                    <div class="btn-group" role="group" aria-label="Case Actions">
                        <a href="' . route('admin.patient.cases.view', $row->id) . '" class="btn btn-sm btn-secondary" title="View Case">
                            <i class="bi bi-eye"></i>
                        </a>
                        <a href="' . route('admin.patient.cases.editreport', $row->id) . '" class="btn btn-sm btn-primary" title="Edit Report">
                            <i class="bi bi-pencil-square"></i>
                        </a>
                        <a href="' . route('admin.patient.cases.followup', $row->id) . '" class="btn btn-sm btn-info" title="Follow-Up">
                            <i class="bi bi-arrow-repeat"></i>
                        </a>
                        <a href="' . route('admin.patient.cases.physicalgeneral', $row->id) . '" class="btn btn-sm btn-warning d-none" title="Physical & General">
                            <i class="bi bi-person-lines-fill"></i>
                        </a>
                        <button data-id="' . $row->id . '" class="btn btn-sm btn-danger deleteBtn" title="Delete">
                            <i class="bi bi-trash"></i>
                        </button>
                    </div>
                ';
            })
            ->rawColumns(['action'])
            ->make(true);
    }

    return view('admin.patients.case-records.listreport', compact('pageTitle'));
}
public function view($id)
{
    $case = CaseRecord::with(['patient', 'doctor'])->findOrFail($id);
	
       

    return view('admin.patients.case-records.view', compact('case'));
}

public function followup($id)
{
    $case = CaseRecord::with('patient', 'doctor')->findOrFail($id);
	$followupGeneral = json_decode($case->followup_general ?? '{}', true);
    return view('admin.patients.case-records.followup', compact('followupGeneral','case'));
}

public function physicalGeneral($id)
{  
    $case = CaseRecord::with('patient', 'doctor')->findOrFail($id);
	$physicalGeneral = json_decode($case->physical_general ?? '{}', true);
    return view('admin.patients.case-records.physical-general', compact('case', 'physicalGeneral'));
}
	public function addcases()
{
    $pageTitle = 'Add Cases';

    $hospitalId = auth()->user()->hospital_id;

    $patients = User::where('role', 'patient')->where('hospital_id', $hospitalId)->get();
    $doctors  = User::where('role', 'doctor')->where('hospital_id', $hospitalId)->get();
    $symptoms = Symptom::where('hospital_id', $hospitalId)->get();
    $treatments = Treatment::where('hospital_id', $hospitalId)->get();
    $advices = Advice::where('hospital_id', $hospitalId)->get();
    $diagnoses = Diagnosis::where('hospital_id', $hospitalId)->get();

    return view('admin.patients.case-records.createreport', compact(
        'doctors', 'patients', 'symptoms', 'diagnoses', 'advices', 'treatments', 'pageTitle'
    ));
}
	
	
    public function store(Request $request)
    {
        $request->validate([
            'date' => 'required|date',
            'patient_id' => 'required|exists:users,id',
        ]);

        CaseRecord::create($request->all());
        return redirect()->route('admin.patient.cases.index')->with('success', 'Cases added successfully.');
    }






public function storecasedata(Request $request)
{
    $validated = $request->validate([
        'patient_id' => 'required|exists:users,id',
        'doctor_id'  => 'required|exists:users,id',
        'date'       => 'required|date',

        'diagnosis_list' => 'nullable|array',
        'investigations' => 'nullable|array',
        'remedies'       => 'nullable|array',

        // Optional fields
        'past_treatment_history' => 'nullable|string',
        'menstrual_history'      => 'nullable|string',
        'obstetric_history'      => 'nullable|string',
        'physical_appearance'    => 'nullable|string',
        'general_physical_exam'  => 'nullable|string',
        'local_exam'             => 'nullable|string',

        // Family history
        'fh_f'        => 'nullable|string',
        'fh_b'        => 'nullable|string',
        'fh_paternal' => 'nullable|string',
        'fh_m'        => 'nullable|string',
        'fh_s'        => 'nullable|string',
        'fh_maternal' => 'nullable|string',

        // Vitals
        'bp'     => 'nullable|string',
        'weight' => 'nullable|string',
        'height' => 'nullable|string',
        'temp'   => 'nullable|string',

        // Patient detail JSON block
        'patient_detail.name'       => 'nullable|string',
        'patient_detail.phone'      => 'nullable|string',
        'patient_detail.age'        => 'nullable|string',
        'patient_detail.altphone'   => 'nullable|string',
        'patient_detail.occupation' => 'nullable|string',
        'patient_detail.marital'    => 'nullable|string',
        'patient_detail.address'    => 'nullable|string',
    ]);

    // Merge diagnosis and investigation pairs
    $combined = [];
    $diagnosis = $request->diagnosis_list ?? [];
    $investigations = $request->investigations ?? [];

    foreach ($diagnosis as $index => $diag) {
        $combined[] = [
            'diagnosis'     => $diag,
            'investigation' => $investigations[$index] ?? null,
        ];
    }

    $caseData = [
        'patient_id' => $request->patient_id,
        'doctor_id'  => $request->doctor_id,
        'date'       => $request->date,
        'report'     => 1,

        'patient_detail' => json_encode($request->patient_detail ?? [], JSON_UNESCAPED_UNICODE),

        // Store as JSON strings to prevent "Array to string" error
        'diagnosis_list'   => json_encode($request->diagnosis_list ?? []),
        'investigations'   => json_encode($request->investigations ?? []),
        'remedies'         => json_encode($request->remedies ?? []),

        'past_treatment_history' => $request->past_treatment_history,
        'menstrual_history'      => $request->menstrual_history,
        'obstetric_history'      => $request->obstetric_history,
        'physical_appearance'    => $request->physical_appearance,
        'general_physical_exam'  => $request->general_physical_exam,
        'local_exam'             => $request->local_exam,

        'fh_f'        => $request->fh_f,
        'fh_b'        => $request->fh_b,
        'fh_paternal' => $request->fh_paternal,
        'fh_m'        => $request->fh_m,
        'fh_s'        => $request->fh_s,
        'fh_maternal' => $request->fh_maternal
,

        'vitals' => json_encode([
            'bp'     => $request->bp,
            'weight' => $request->weight,
            'height' => $request->height,
            'temp'   => $request->temp,
        ]), 'doctor_comments'   => $request->doctor_comments,
    ];

    CaseRecord::create($caseData);

    return redirect()->route('admin.patient.cases.report')
        ->with('success', 'Case successfully created.');
}

public function updatecasedata(Request $request, $id)
{
	
	// echo "<pre>"; print_r($request->all()); exit;
    $validated = $request->validate([
        'patient_id' => 'required|exists:users,id',
        'doctor_id'  => 'required|exists:users,id',
        'date'       => 'required|date',

        'diagnosis_list' => 'nullable|array',
        'investigations' => 'nullable|array',
        'remedies'       => 'nullable|array',

        'past_treatment_history' => 'nullable|string',
        'menstrual_history'      => 'nullable|string',
        'obstetric_history'      => 'nullable|string',
        'physical_appearance'    => 'nullable|string',
        'general_physical_exam'  => 'nullable|string',
        'local_exam'             => 'nullable|string',

        'fh_f'        => 'nullable|string',
        'fh_b'        => 'nullable|string',
        'fh_paternal' => 'nullable|string',
        'fh_m'        => 'nullable|string',
        'fh_s'        => 'nullable|string',
        'fh_maternal' => 'nullable|string',

        'bp'     => 'nullable|string',
        'weight' => 'nullable|string',
        'height' => 'nullable|string',
        'temp'   => 'nullable|string',

        'patient_detail.name'       => 'nullable|string',
        'patient_detail.phone'      => 'nullable|string',
        'patient_detail.age'        => 'nullable|string',
        'patient_detail.altphone'   => 'nullable|string',
        'patient_detail.occupation' => 'nullable|string',
        'patient_detail.marital'    => 'nullable|string',
        'patient_detail.address'    => 'nullable|string',
    ]);

    $case = CaseRecord::findOrFail($id);

    $diagnosis = $request->diagnosis_list ?? [];
    $investigations = $request->investigations ?? [];

    $combined = [];
    foreach ($diagnosis as $index => $diag) {
        $combined[] = [
            'diagnosis'     => $diag,
            'investigation' => $investigations[$index] ?? null,
        ];
    }

    $case->update([
        'patient_id' => $request->patient_id,
        'doctor_id'  => $request->doctor_id,
        'date'       => $request->date,
        'report'     => 1,

        'patient_detail' => json_encode($request->patient_detail),
        'diagnosis_and_investigations' => json_encode($combined),
        'remedies'                     => json_encode($request->remedies ?? []),

        'past_treatment_history' => $request->past_treatment_history,
        'menstrual_history'      => $request->menstrual_history,
        'obstetric_history'      => $request->obstetric_history,
        'physical_appearance'    => $request->physical_appearance,
        'general_physical_exam'  => $request->general_physical_exam,
        'local_exam'             => $request->local_exam,
		'doctor_comments'        => $request->doctor_comments,
        'fh_f'        => $request->fh_f,
        'fh_b'        => $request->fh_b,
        'fh_paternal' => $request->fh_paternal,
        'fh_m'        => $request->fh_m,
        'fh_s'        => $request->fh_s,
        'fh_maternal' => $request->fh_maternal,
		
		
        'appetite'        => $request->appetite,
        'hunger'        => $request->hunger,
        'thermals'        => $request->thermals,
        'thirst'        => $request->thirst,
        'cravings'        => $request->cravings,
        'aversions'        => $request->aversions,
        'bladder'        => $request->bladder,
        'bowels'        => $request->bowels,
        'perspiration'        => $request->perspiration,
        'sleep'        => $request->sleep,
        'sleep_position'        => $request->sleep_position,
        'dreams'        => $request->dreams,
        'sensitivity'        => $request->sensitivity,
        'tongue'        => $request->tongue,
        'will'        => $request->will,
        'sun_aggravation'        => $request->sun_aggravation,
        'will'        => $request->will,
        'intellect'        => $request->intellect,
        'morals'        => $request->morals,
        'speed_reaction'        => $request->speed_reaction,
        'fears'        => $request->fears,
        'bro_code'        => $request->bro_code,

        'vitals' => json_encode([
            'bp'     => $request->bp,
            'weight' => $request->weight,
            'height' => $request->height,
            'tempo'   => $request->temp,
        ]),
    ]);

    return redirect()->route('admin.patient.cases.report')
        ->with('success', 'Case successfully updated.');
}

public function editCaseReport($id)
{
    $pageTitle = 'Edit Case Report';

    $hospitalId = auth()->user()->hospital_id;

    $case = CaseRecord::with(['patient', 'doctor'])->where('report', 1)->findOrFail($id);

    $patients = User::where('role', 'patient')->where('hospital_id', $hospitalId)->get();
    $doctors  = User::where('role', 'doctor')->where('hospital_id', $hospitalId)->get();
    $symptoms = Symptom::where('hospital_id', $hospitalId)->get();
    $treatments = Treatment::where('hospital_id', $hospitalId)->get();
    $advices = Advice::where('hospital_id', $hospitalId)->get();
    $diagnoses = Diagnosis::where('hospital_id', $hospitalId)->get();

    
    $case->diagnosis_and_investigations = json_decode($case->diagnosis_and_investigations, true);
    $case->remedies = json_decode($case->remedies, true);
    $case->vitals = json_decode($case->vitals, true);
    $case->family_history = json_decode($case->family_history, true);
    $case->patient_detail = json_decode($case->patient_detail, true);
	
	
		
    return view('admin.patients.case-records.editreport', compact(
        'pageTitle', 'case', 'doctors', 'patients', 'symptoms', 'treatments', 'advices', 'diagnoses'
    ));
}


    public function edit($id)
    {
         $pageTitle = 'Edit Cases';
        $case = CaseRecord::findOrFail($id);
        return view('admin.patients.case-records.edit', [
            'case' => $case,
            'patients' => User::where('role','patient')->get(),
            'symptoms' => Symptom::all(),
            'diagnoses' => Diagnosis::all(),
            'advices' => Advice::all(),
            'treatments' => Treatment::all(),
        ], compact('pageTitle'));
    }
    public function update(Request $request, $id)
	{
		$request->validate([
			'date' => 'required|date',
			'patient_id' => 'required|exists:users,id',
		]);

		$case = CaseRecord::findOrFail($id);

		if ($request->hasFile('image')) {
			if (!empty($case->image) && Storage::disk('public')->exists($case->image)) {
				Storage::disk('public')->delete($case->image);
			}
			$fileName = time() . '_' . uniqid() . '.' . $request->file('image')->getClientOriginalExtension();
			$photoPath = $request->file('image')->storeAs('case_image', $fileName, 'public');
			$case->image = $photoPath;
		}

		$case->date = $request->date;
		$case->patient_id = $request->patient_id;
		$case->save();

		return redirect()->route('admin.patient.cases.index')->with('success', 'Cases updated successfully.');
	}


    public function destroy($id)
    {
        CaseRecord::find($id)->delete();
        return response()->json([
            'success' => true,
            'message' => 'Cases deleted successfully.'
        ]);
    }
public function storePhysicalGeneral(Request $request)
{
    $request->validate([
        'case_id' => 'required|exists:case_records,id',
       
    ]);

    $case = CaseRecord::findOrFail($request->case_id);

   
    $case->physical_general = json_encode([
        'date'            => $request->date,
        'appetite'        => $request->input('physical.appetite'),
        'hunger'          => $request->input('physical.hunger'),
        'thermals'        => $request->input('physical.thermals'),
        'thirst'          => $request->input('physical.thirst'),
        'cravings'        => $request->input('physical.cravings'),
        'aversions'       => $request->input('physical.aversions'),
        'bladder'         => $request->input('physical.bladder'),
        'bowels'          => $request->input('physical.bowels'),
        'perspiration'    => $request->input('physical.perspiration'),
        'sleep'           => $request->input('physical.sleep'),
        'sleep_position'  => $request->input('physical.sleep_position'),
        'sensitivity'     => $request->input('physical.sensitivity'),
        'tongue'          => $request->input('physical.tongue'),
        'sun_aggravation' => $request->input('physical.sun_aggravation'),

        'will'            => $request->input('mental.will'),
        'intellect'       => $request->input('mental.intellect'),
        'morals'          => $request->input('mental.morals'),
        'speed_reaction'  => $request->input('mental.speed_reaction'),
        'fears'           => $request->input('mental.fears'),
        'childhood'       => $request->input('mental.childhood'),
        'dreams'          => $request->input('mental.dreams'),
        'habits'          => $request->input('mental.habits'),
    ]);

    $case->save();

    return redirect()
        ->route('admin.patient.cases.report')
        ->with('success', 'Physical & Mental General data saved successfully.');
}
	public function storeFollowup(Request $request)
	{
		$request->validate([
			'case_id'     => 'required|exists:case_records,id',
			'date'        => 'required|date',
			'observation' => 'required|string',
			'treatment'   => 'required|string',
		]);

		$case = CaseRecord::findOrFail($request->case_id);

		$existing = json_decode($case->followup_general ?? '[]', true);

		$existing[] = [
			'date'        => $request->date,
			'observation' => $request->observation,
			'treatment'   => $request->treatment,
		];

		$case->followup_general = json_encode($existing);
		$case->save();

		return redirect()
			->route('admin.patient.cases.followup', $case->id)
			->with('success', 'Follow-up added successfully.');
	}
	
	
	public function caseFollowOnGet(Request $request, $id){
		
	}
	
	public function caseFollowOnPost(Request $request, $id){
		
	}



}
