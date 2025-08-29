<?php

namespace App\Http\Controllers;

use App\Models\ArchiveStatus;
use Illuminate\Http\Request;

class AdminArchiveStatusController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $statuses = ArchiveStatus::orderBy('name')->get();
        $statuses = ArchiveStatus::query(); 
        if ($request->has('searchName') && !empty($request->searchName)) {
            $searchName = $request->searchName;
            $statuses->where(function($q) use ($searchName) {
                $q->where('name', 'like', '%' . $searchName . '%');
                  
            });
        } 
        $statuses = $statuses->paginate(10); 
        $statuses->appends($request->all());
        return view('admin.archive_statuses.index', compact('statuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.archive_statuses.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|unique:archive_statuses,name',
        ]);
        ArchiveStatus::create(['name' => $request->name]);
        return redirect()->route('archive-statuses.index')->with('success', 'Status created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ArchiveStatus $archive_status)
    {
        return view('admin.archive_statuses.edit', compact('archive_status'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ArchiveStatus $archive_status)
    {
        $request->validate([
            'name' => 'required|unique:archive_statuses,name,' . $archive_status->id,
        ]);
        $archive_status->update(['name' => $request->name]);
        return redirect()->route('archive-statuses.index')->with('success', 'Status updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ArchiveStatus $archive_status)
    {
        $archive_status->delete();
        return redirect()->route('archive-statuses.index')->with('success', 'Status deleted successfully.');
    }
}
