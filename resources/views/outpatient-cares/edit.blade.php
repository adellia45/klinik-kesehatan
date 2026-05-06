@extends('layouts.admin')

@section('title', 'Edit Data Rawat Jalan')
@section('header', 'Edit Data Rawat Jalan')

@section('content')
<h1>Edit Data Rawat Jalan</h1>
<form action="{{ route('outpatient-cares.update', $outpatientCare->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="patient_id" class="form-label">Pilih Pasien</label>
        <select name="patient_id" id="patient_id" class="form-select" required>
            <option value="">-- Pilih Pasien --</option>
            @foreach ($patients as $patient)
                <option value="{{ $patient->id }}" {{ old('patient_id', $outpatientCare->patient_id) == $patient->id ? 'selected' : '' }}>{{ $patient->name }} (NIK: {{ $patient->nik }})</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="doctor_id" class="form-label">Pilih Dokter</label>
        <select name="doctor_id" id="doctor_id" class="form-select" required>
            <option value="">-- Pilih Dokter --</option>
            @foreach ($doctors as $doctor)
                <option value="{{ $doctor->id }}" {{ old('doctor_id', $outpatientCare->doctor_id) == $doctor->id ? 'selected' : '' }}>{{ $doctor->name }} - {{ $doctor->specialization }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="disease_id" class="form-label">Pilih Penyakit</label>
        <select name="disease_id" id="disease_id" class="form-select" required>
            <option value="">-- Pilih Penyakit --</option>
            @foreach ($diseases as $disease)
                <option value="{{ $disease->id }}" {{ old('disease_id', $outpatientCare->disease_id) == $disease->id ? 'selected' : '' }}>{{ $disease->name }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="check_in_date" class="form-label">Tanggal Periksa</label>
        <input type="date" class="form-control" id="check_in_date" name="check_in_date" value="{{ old('check_in_date', $outpatientCare->check_in_date->format('Y-m-d')) }}" required>
    </div>
    <div class="mb-3">
        <label for="symptoms" class="form-label">Gejala</label>
        <textarea class="form-control" id="symptoms" name="symptoms" rows="3" required>{{ old('symptoms', $outpatientCare->symptoms) }}</textarea>
    </div>
    <div class="mb-3">
        <label for="diagnosis" class="form-label">Diagnosis</label>
        <textarea class="form-control" id="diagnosis" name="diagnosis" rows="3">{{ old('diagnosis', $outpatientCare->diagnosis) }}</textarea>
    </div>
    <div class="mb-3">
        <label for="treatment" class="form-label">Tindakan/Obatan</label>
        <textarea class="form-control" id="treatment" name="treatment" rows="3">{{ old('treatment', $outpatientCare->treatment) }}</textarea>
    </div>
    <div class="mb-3">
        <label for="cost" class="form-label">Biaya (opsional)</label>
        <input type="number" class="form-control" id="cost" name="cost" step="0.01" value="{{ old('cost', $outpatientCare->cost) }}">
    </div>

    <a href="{{ route('outpatient-cares.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection