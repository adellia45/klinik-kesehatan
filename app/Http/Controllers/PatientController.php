<?php

namespace App\Http\Controllers;

use App\Models\Patient; // <-- Pastikan ini ada
use Illuminate\Http\Request;

class PatientController extends Controller
{
    // Menampilkan daftar semua pasien
    public function index()
    {
        $patients = Patient::orderBy('id')->get();
        return view('patients.index', compact('patients'));
    }

    // Menampilkan form untuk membuat pasien baru
    public function create()
    {
        return view('patients.create');
    }

    // Menyimpan data pasien baru ke database
    public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'nik' => 'required|string|unique:patients,nik',
        'birth_date' => 'required|date',
        'gender' => 'required|in:Laki-laki,Perempuan',
        'address' => 'required|string',
        'phone' => 'required|string|max:15',
    ]);

    Patient::create($request->all());
    return redirect()->route('patients.index')->with('success', 'Pasien berhasil ditambahkan.');
}

    // Menampilkan detail pasien tertentu
    public function show(Patient $patient)
    {
        return view('patients.show', compact('patient'));
    }

    // Menampilkan form untuk mengedit data pasien
    public function edit(Patient $patient)
    {
        return view('patients.edit', compact('patient'));
    }

    // Mengupdate data pasien di database
    public function update(Request $request, Patient $patient)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'nik' => 'required|string|unique:patients,nik,' . $patient->id, // NIK unik, kecuali untuk data ini sendiri
            'birth_date' => 'required|date',
            'gender' => 'required|in:Laki-laki,Perempuan',
            'address' => 'required|string',
            'phone' => 'required|string|max:15',
        ]);

        $patient->update($request->all());
        return redirect()->route('patients.index')->with('success', 'Data pasien berhasil diperbarui.');
    }

    // Menghapus data pasien
    public function destroy(Patient $patient)
    {
        $patient->delete();
        return redirect()->route('patients.index')->with('success', 'Pasien berhasil dihapus.');
    }
}