<?php

namespace App\Http\Controllers;

use App\Models\InpatientCare; // <-- Pastikan ini ada
use App\Models\Patient;       // <-- Tambahkan ini
use App\Models\Doctor;        // <-- Tambahkan ini
use App\Models\Disease;       // <-- Tambahkan ini
use Illuminate\Http\Request;

class InpatientCareController extends Controller
{
    // Menampilkan daftar semua rawat inap
    public function index()
    {
        // 'with' akan mengambil data patient, doctor, dan disease sekaligus
        $inpatientCares = InpatientCare::with(['patient', 'doctor', 'disease'])->get();
        return view('inpatient-cares.index', compact('inpatientCares'));
    }

    // Menampilkan form untuk membuat rawat inap baru
    public function create()
    {
        // Ambil semua data untuk dropdown
        $patients = Patient::orderBy('name')->get();
        $doctors = Doctor::orderBy('name')->get();
        $diseases = Disease::orderBy('name')->get();

        return view('inpatient-cares.create', compact('patients', 'doctors', 'diseases'));
    }

    // Menyimpan data rawat inap baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'disease_id' => 'required|exists:diseases,id',
            'admission_date' => 'required|date',
            'discharge_date' => 'nullable|date|after_or_equal:admission_date', // Tanggal keluar harus sama atau setelah tanggal masuk
            'room_number' => 'required|string|max:50',
            'notes' => 'nullable|string',
            'total_cost' => 'nullable|numeric|min:0',
        ]);

        InpatientCare::create($request->all());
        return redirect()->route('inpatient-cares.index')->with('success', 'Data rawat inap berhasil ditambahkan.');
    }

    // Menampilkan detail rawat inap tertentu
    public function show(InpatientCare $inpatientCare)
    {
        // Load relasi agar bisa ditampilkan
        $inpatientCare->load(['patient', 'doctor', 'disease']);
        return view('inpatient-cares.show', compact('inpatientCare'));
    }

    // Menampilkan form untuk mengedit data rawat inap
    public function edit(InpatientCare $inpatientCare)
    {
        $patients = Patient::orderBy('name')->get();
        $doctors = Doctor::orderBy('name')->get();
        $diseases = Disease::orderBy('name')->get();

        return view('inpatient-cares.edit', compact('inpatientCare', 'patients', 'doctors', 'diseases'));
    }

    // Mengupdate data rawat inap di database
    public function update(Request $request, InpatientCare $inpatientCare)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'disease_id' => 'required|exists:diseases,id',
            'admission_date' => 'required|date',
            'discharge_date' => 'nullable|date|after_or_equal:admission_date',
            'room_number' => 'required|string|max:50',
            'notes' => 'nullable|string',
            'total_cost' => 'nullable|numeric|min:0',
        ]);

        $inpatientCare->update($request->all());
        return redirect()->route('inpatient-cares.index')->with('success', 'Data rawat inap berhasil diperbarui.');
    }

    // Menghapus data rawat inap
    public function destroy(InpatientCare $inpatientCare)
    {
        $inpatientCare->delete();
        return redirect()->route('inpatient-cares.index')->with('success', 'Data rawat inap berhasil dihapus.');
    }
}