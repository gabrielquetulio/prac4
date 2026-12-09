<?php

namespace App\Http\Controllers;

use App\Http\Requests\MuralInspectionRequest;
use App\Models\MuralInspection;

class MuralInspectionController extends Controller
{
    public function index()
    {
        $inspections = MuralInspection::orderByDesc('inspection_date')->orderBy('mural_code')->paginate(10);
        return view('inspections.index', compact('inspections'));
    }

    public function create()
    {
        return view('inspections.create');
    }

    public function store(MuralInspectionRequest $request)
    {
        $data = $request->validated();

        // Priority is always calculated on the server, never taken from the form.
        $data['follow_up_priority'] = MuralInspection::calculatePriority(
            $data['condition'], (int) $data['affected_area_percent']
        );

        // Creator assignment: user_id comes from the authenticated administrator
        // through the hasMany relationship, not from user input.
        $request->user()->muralInspections()->create($data);

        return redirect()->route('inspections.index')->with('success', 'Inspection added.');
    }

    public function show(MuralInspection $inspection)
    {
        return view('inspections.show', compact('inspection'));
    }

    public function edit(MuralInspection $inspection)
    {
        return view('inspections.edit', compact('inspection'));
    }

    public function update(MuralInspectionRequest $request, MuralInspection $inspection)
    {
        $data = $request->validated();
        $data['follow_up_priority'] = MuralInspection::calculatePriority(
            $data['condition'], (int) $data['affected_area_percent']
        );
        $inspection->update($data);

        return redirect()->route('inspections.show', $inspection)->with('success', 'Inspection updated.');
    }

    public function destroy(MuralInspection $inspection)
    {
        // Only this record is removed; other inspections of the mural stay.
        $inspection->delete();
        return redirect()->route('inspections.index')->with('success', 'Inspection deleted.');
    }
}