<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CasePlan;

class CasePlanController extends Controller
{
    // Show all case plans for current hospital
    public function index()
    {
        $pageTitle = 'Case Plans';
        $hospitalId = auth()->user()->hospital_id;

        $casePlans = CasePlan::where('hospital_id', $hospitalId)->get();

        return view('admin.case_plans.index', compact('pageTitle', 'casePlans'));
    }

    // Store (create new case plan)
    public function store(Request $request)
    {
        $request->validate([
            'plan_name' => 'required|string|max:255',
            'duration' => 'nullable|string|max:100',
            'changes' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        CasePlan::create([
            'hospital_id' => auth()->user()->hospital_id,
            'plan_name' => $request->plan_name,
            'duration' => $request->duration,
            'changes' => $request->changes,
            'description' => $request->description,
        ]);

        return redirect()->back()->with('success', 'Case Plan created successfully.');
    }

    // Return data for edit modal (AJAX)
    public function edit($id)
    {
        $hospitalId = auth()->user()->hospital_id;

        $casePlan = CasePlan::where('id', $id)
            ->where('hospital_id', $hospitalId)
            ->firstOrFail();

        return response()->json([
            'id' => $casePlan->id,
            'plan_name' => $casePlan->plan_name,
            'duration' => $casePlan->duration,
            'changes' => $casePlan->changes,
            'description' => $casePlan->description,
        ]);
    }

    // Update (AJAX)
    public function update(Request $request, $id)
    {
        $hospitalId = auth()->user()->hospital_id;

        $casePlan = CasePlan::where('id', $id)
            ->where('hospital_id', $hospitalId)
            ->firstOrFail();

        $request->validate([
            'plan_name' => 'required|string|max:255',
            'duration' => 'nullable|string|max:100',
            'changes' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $casePlan->update([
            'plan_name' => $request->plan_name,
            'duration' => $request->duration,
            'changes' => $request->changes,
            'description' => $request->description,
        ]);

        return response()->json(['message' => 'Case Plan updated successfully.']);
    }

    // Delete case plan
    public function destroy($id)
    {
        $hospitalId = auth()->user()->hospital_id;

        $casePlan = CasePlan::where('id', $id)
            ->where('hospital_id', $hospitalId)
            ->firstOrFail();

        $casePlan->delete();

        return redirect()->back()->with('success', 'Case Plan deleted successfully.');
    }
}
