<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Branch;
use Yajra\DataTables\DataTables;

class BranchController extends Controller
{
    
    public function index(Request $request)
    {
        $pageTitle = 'Branch';

        
        if ($request->ajax()) {
            $branches = Branch::where('hospital_id', auth()->user()->hospital_id)->get();

            return DataTables::of($branches)
                ->addColumn('action', function ($row) {
                    return '
                        <button 
                            class="btn btn-sm btn-primary edit-btn"
                            data-id="'        . $row->id                              . '"
                            data-name="'      . htmlspecialchars($row->name,        ENT_QUOTES) . '"
                            data-description="'. htmlspecialchars($row->description, ENT_QUOTES) . '"
                            data-address="'   . htmlspecialchars($row->address,     ENT_QUOTES) . '"
                            data-latitude="'  . $row->latitude                       . '"
                            data-longitude="' . $row->longitude                      . '"
                        >
                            <i class="bi bi-pencil-square"></i> Edit
                        </button>
                        <button 
                            class="btn btn-sm btn-danger delete-btn" 
                            data-id="' . $row->id . '"
                        >
                            <i class="bi bi-trash"></i> Delete
                        </button>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

      
        return view('admin.branch.index', compact('pageTitle'));
    }

    
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
       
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
        ]);

        try {
            Branch::create([
                'hospital_id' => auth()->user()->hospital_id,
                'name'        => $request->name,
                'description' => $request->description,
                'address'     => $request->address,
                'latitude'    => $request->latitude,
                'longitude'   => $request->longitude,
            ]);
 return redirect()->back()->with('success', 'Branch created successfully.');
           
        } catch (\Exception $e) {
            \Log::error('Branch Store Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Failed to create branch.');
        }
    }

    
    public function update(Request $request, $id)
    {
        $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'required|string',
            'address'     => 'nullable|string|max:255',
            'latitude'    => 'nullable|numeric',
            'longitude'   => 'nullable|numeric',
        ]);

        try {
            $branch = Branch::findOrFail($id);

            $branch->update([
                'name'        => $request->name,
                'description' => $request->description,
                'address'     => $request->address,
                'latitude'    => $request->latitude,
                'longitude'   => $request->longitude,
            ]);

            return redirect()->back()->with('success', 'Branch updated successfully.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return redirect()->back()->with('error', 'Branch not found.');
        } catch (\Exception $e) {
            \Log::error('Branch Update Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        }
    }

    
    public function destroy($id)
    {
        try {
            $branch = Branch::findOrFail($id);
            $branch->delete();

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            \Log::error('Branch Destroy Error: ' . $e->getMessage());
            return response()->json(['success' => false], 500);
        }
    }
}
