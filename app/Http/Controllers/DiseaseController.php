<?php

namespace App\Http\Controllers;

use App\Models\Disease; // <-- Pastikan ini ada
use Illuminate\Http\Request;

class DiseaseController extends Controller
{
    // Menampilkan daftar semua penyakit
    public function index()
    {
        $diseases = Disease::orderBy('name')->get();
        return view('diseases.index', compact('diseases'));
    }

    // Menampilkan form untuk membuat penyakit baru
    public function create()
    {
        return view('diseases.create');
    }

    // Menyimpan data penyakit baru ke database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:diseases,name', // Nama penyakit harus unik
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        Disease::create($request->all());
        return redirect()->route('diseases.index')->with('success', 'Penyakit berhasil ditambahkan.');
    }

    // Menampilkan detail penyakit tertentu
    public function show(Disease $disease)
    {
        return view('diseases.show', compact('disease'));
    }

    // Menampilkan form untuk mengedit data penyakit
    public function edit(Disease $disease)
    {
        return view('diseases.edit', compact('disease'));
    }

    // Mengupdate data penyakit di database
    public function update(Request $request, Disease $disease)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:diseases,name,' . $disease->id, // Unik, kecuali untuk data ini sendiri
            'category' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $disease->update($request->all());
        return redirect()->route('diseases.index')->with('success', 'Data penyakit berhasil diperbarui.');
    }

    // Menghapus data penyakit
    public function destroy(Disease $disease)
    {
        $disease->delete();
        return redirect()->route('diseases.index')->with('success', 'Penyakit berhasil dihapus.');
    }
}