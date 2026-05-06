@extends('layouts.admin')

@section('title', 'Tambah Data Rawat Inap')
@section('header', 'Tambah Data Rawat Inap')

@section('content')
<h1>Tambah Data Rawat Inap</h1>
<form action="{{ route('inpatient-cares.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label for="patient_id" class="form-label">Pilih Pasien</label>
        <select name="patient_id" id="patient_id" class="form-select" required>
            <option value="">-- Pilih Pasien --</option>
            @foreach ($patients as $patient)
                <option value="{{ $patient->id }}">{{ $patient->name }} (NIK: {{ $patient->nik }})</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="doctor_id" class="form-label">Pilih Dokter</label>
        <select name="doctor_id" id="doctor_id" class="form-select" required>
            <option value="">-- Pilih Dokter --</option>
            @foreach ($doctors as $doctor)
                <option value="{{ $doctor->id }}">{{ $doctor->name }} - {{ $doctor->specialization }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="disease_id" class="form-label">Pilih Penyakit</label>
        <select name="disease_id" id="disease_id" class="form-select" required>
            <option value="">-- Pilih Penyakit --</option>
            @foreach ($diseases as $disease)
                <option value="{{ $disease->id }}">{{ $disease->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="admission_date" class="form-label">Tanggal Masuk</label>
                <input type="date" class="form-control" id="admission_date" name="admission_date" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="discharge_date" class="form-label">Tanggal Keluar (kosongkan jika masih dirawat)</label>
                <input type="date" class="form-control" id="discharge_date" name="discharge_date">
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label for="room_number" class="form-label">Nomor Ruangan</label>
        <input type="text" class="form-control" id="room_number" name="room_number" placeholder="Contoh: A-101" required>
    </div>

    <div class="mb-3">
        <label for="notes" class="form-label">Catatan Tambahan</label>
        <textarea class="form-control" id="notes" name="notes" rows="3"></textarea>
    </div>

    <div class="mb-3">
        <label for="total_cost" class="form-label">Total Biaya (opsional)</label>
        <input type="number" class="form-control" id="total_cost" name="total_cost" step="0.01">
    </div>

    <a href="{{ route('inpatient-cares.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
@endsection