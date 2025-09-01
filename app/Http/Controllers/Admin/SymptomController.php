<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Symptom;

class SymptomController extends Controller
{
    /**
     * Display a listing of the resource.
     */
  public function index()
{
    $pageTitle = 'Symptoms';
    $hospitalId = auth()->user()->hospital_id;  

    
    $symptoms = Symptom::where('hospital_id', $hospitalId)->get();

    return view('admin.symptoms.index', compact('symptoms', 'pageTitle'));
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);
		// echo "<pre>"; print_r($request->all()); exit;
		$data = $request->only(['name', 'description']);
		$data['hospital_id'] = auth()->user()->hospital_id; 
        Symptom::create($data);
        return redirect()->back()->with('success', 'Symptom added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }
	
	
    // public function store(Request $request)
    // {
        // $request->validate([
            // 'name' => 'required|string|max:255',
            // 'description' => 'nullable|string',
        // ]);
		// $symptom = new Symptom();
        // $symptom->insert($request->only(['name', 'description']));
        // return redirect()->back()->with('success', 'Symptom created successfully.');
    // }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Symptom $symptom)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $symptom->update($request->only(['name', 'description']));
        return redirect()->back()->with('success', 'Symptom updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Symptom $symptom)
    {
        $symptom->delete();
        return redirect()->back()->with('success', 'Symptom deleted successfully.');
    }
}
