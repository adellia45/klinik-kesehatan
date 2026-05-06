<?php

namespace App\Http\Controllers;

use App\Models\OutpatientCare;
use App\Models\Patient;
use App\Models\Doctor;
use App\Models\Disease;
use Illuminate\Http\Request;

class OutpatientCareController extends Controller
{
    public function index()
    {
        $outpatientCares = OutpatientCare::with(['patient', 'doctor', 'disease'])->get();
        return view('outpatient-cares.index', compact('outpatientCares'));
    }

    public function create()
    {
        $patients = Patient::orderBy('name')->get();
        $doctors = Doctor::orderBy('name')->get();
        $diseases = Disease::orderBy('name')->get();

        return view('outpatient-cares.create', compact('patients', 'doctors', 'diseases'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'disease_id' => 'required|exists:diseases,id',
            'check_in_date' => 'required|date',
            'symptoms' => 'required|string',
            'diagnosis' => 'nullable|string',
            'treatment' => 'nullable|string',
            'cost' => 'nullable|numeric|min:0',
        ]);

        OutpatientCare::create($request->all());
        return redirect()->route('outpatient-cares.index')->with('success', 'Data rawat jalan berhasil ditambahkan.');
    }

    public function show(OutpatientCare $outpatientCare)
    {
        $outpatientCare->load(['patient', 'doctor', 'disease']);
        return view('outpatient-cares.show', compact('outpatientCare'));
    }

    public function edit(OutpatientCare $outpatientCare)
    {
        $patients = Patient::orderBy('name')->get();
        $doctors = Doctor::orderBy('name')->get();
        $diseases = Disease::orderBy('name')->get();

        return view('outpatient-cares.edit', compact('outpatientCare', 'patients', 'doctors', 'diseases'));
    }

    public function update(Request $request, OutpatientCare $outpatientCare)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'disease_id' => 'required|exists:diseases,id',
            'check_in_date' => 'required|date',
            'symptoms' => 'required|string',
            'diagnosis' => 'nullable|string',
            'treatment' => 'nullable|string',
            'cost' => 'nullable|numeric|min:0',
        ]);

        $outpatientCare->update($request->all());
        return redirect()->route('outpatient-cares.index')->with('success', 'Data rawat jalan berhasil diperbarui.');
    }

    public function destroy(OutpatientCare $outpatientCare)
    {
        $outpatientCare->delete();
        return redirect()->route('outpatient-cares.index')->with('success', 'Data rawat jalan berhasil dihapus.');
    }
}