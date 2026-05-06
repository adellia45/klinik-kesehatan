@extends('layouts.admin')

@section('title', 'Edit Data Rawat Inap')
@section('header', 'Edit Data Rawat Inap')

@section('content')
<h1>Edit Data Rawat Inap</h1>
<form action="{{ route('inpatient-cares.update', $inpatientCare->id) }}" method="POST">
    @csrf
    @method('PUT')

    <!-- Dropdown untuk Patient, Doctor, Disease -->
    <div class="mb-3">
        <label for="patient_id" class="form-label">Pilih Pasien</label>
        <select name="patient_id" id="patient_id" class="form-select" required>
            <option value="">-- Pilih Pasien --</option>
            @foreach ($patients as $patient)
                <option value="{{ $patient->id }}" {{ old('patient_id', $inpatientCare->patient_id) == $patient->id ? 'selected' : '' }}>{{ $patient->name }} (NIK: {{ $patient->nik }})</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="doctor_id" class="form-label">Pilih Dokter</label>
        <select name="doctor_id" id="doctor_id" class="form-select" required>
            <option value="">-- Pilih Dokter --</option>
            @foreach ($doctors as $doctor)
                <option value="{{ $doctor->id }}" {{ old('doctor_id', $inpatientCare->doctor_id) == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }} - {{ $doctor->specialization }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label for="disease_id" class="form-label">Pilih Penyakit</label>
        <select name="disease_id" id="disease_id" class="form-select" required>
            <option value="">-- Pilih Penyakit --</option>
            @foreach ($diseases as $disease)
                <option value="{{ $disease->id }}" {{ old('disease_id', $inpatientCare->disease_id) == $disease->id ? 'selected' : '' }}>{{ $disease->name }}</option>
            @endforeach
        </select>
    </div>

    <!-- Input Fields -->
    <div class="row">
        <div class="col-md-6">
            <div class="mb-3">
                <label for="admission_date" class="form-label">Tanggal Masuk</label>
                <input type="date" class="form-control" id="admission_date" name="admission_date" value="{{ old('admission_date', $inpatientCare->admission_date->format('Y-m-d')) }}" required>
            </div>
        </div>
        <div class="col-md-6">
            <div class="mb-3">
                <label for="discharge_date" class="form-label">Tanggal Keluar</label>
                <input type="date" class="form-control" id="discharge_date" name="discharge_date" value="{{ old('discharge_date', $inpatientCare->discharge_date ? $inpatientCare->discharge_date->format('Y-m-d') : '') }}">
            </div>
        </div>
    </div>

    <div class="mb-3">
        <label for="room_number" class="form-label">Nomor Ruangan</label>
        <input type="text" class="form-control" id="room_number" name="room_number" value="{{ old('room_number', $inpatientCare->room_number) }}" required>
    </div>

    <div class="mb-3">
        <label for="notes" class="form-label">Catatan Tambahan</label>
        <textarea class="form-control" id="notes" name="notes" rows="3">{{ old('notes', $inpatientCare->notes) }}</textarea>
    </div>

    <div class="mb-3">
        <label for="total_cost" class="form-label">Total Biaya (opsional)</label>
        <input type="number" class="form-control" id="total_cost" name="total_cost" step="0.01" value="{{ old('total_cost', $inpatientCare->total_cost) }}">
    </div>

    <a href="{{ route('inpatient-cares.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection