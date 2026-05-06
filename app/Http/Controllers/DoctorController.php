<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use Illuminate\Http\Request;

class DoctorController extends Controller
{
    // Menampilkan daftar semua dokter
    public function index()
    {
        $doctors = Doctor::orderBy('id')->get();
        return view('doctors.index', compact('doctors'));
    }

    // Menampilkan form untuk membuat dokter baru
    public function create()
    {
        return view('doctors.create');
    }

    // Menyimpan data dokter baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string',
        ]);

        Doctor::create($request->all());
        return redirect()->route('doctors.index')->with('success', 'Dokter berhasil ditambahkan.');
    }

    // Menampilkan detail dokter tertentu
    public function show(Doctor $doctor)
    {
        return view('doctors.show', compact('doctor'));
    }

    // Menampilkan form untuk mengedit data dokter
    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', compact('doctor'));
    }

    // Mengupdate data dokter di database
    public function update(Request $request, Doctor $doctor)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'specialization' => 'required|string|max:255',
            'phone' => 'nullable|string|max:15',
            'address' => 'nullable|string',
        ]);

        $doctor->update($request->all());
        return redirect()->route('doctors.index')->with('success', 'Data dokter berhasil diperbarui.');
    }

    // Menghapus data dokter
    public function destroy(Doctor $doctor)
    {
        $doctor->delete();
        return redirect()->route('doctors.index')->with('success', 'Dokter berhasil dihapus.');
    }
}