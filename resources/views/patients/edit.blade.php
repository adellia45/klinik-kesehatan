@extends('layouts.admin')

@section('title', 'Edit Pasien')
@section('header', 'Edit Data Pasien')

@section('content')
<h1>Edit Data Pasien</h1>
<form action="{{ route('patients.update', $patient->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Nama Lengkap</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $patient->name) }}" required>
    </div>
    <div class="mb-3">
        <label for="nik" class="form-label">Nomor Induk Kependudukan (NIK)</label>
        <input type="text" class="form-control" id="nik" name="nik" value="{{ old('nik', $patient->nik) }}" required>
    </div>
    <div class="mb-3">
        <label for="birth_date" class="form-label">Tanggal Lahir</label>
        <input type="date" class="form-control" id="birth_date" name="birth_date" value="{{ old('birth_date', $patient->birth_date->format('Y-m-d')) }}" required>
    </div>
    <div class="mb-3">
        <label for="gender" class="form-label">Jenis Kelamin</label>
        <select name="gender" id="gender" class="form-select" required>
            <option value="">-- Pilih --</option>
            <option value="Laki-laki" {{ old('gender', $patient->gender) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
            <option value="Perempuan" {{ old('gender', $patient->gender) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
        </select>
    </div>
    <div class="mb-3">
        <label for="address" class="form-label">Alamat</label>
        <textarea class="form-control" id="address" name="address" rows="3" required>{{ old('address', $patient->address) }}</textarea>
    </div>
    <div class="mb-3">
        <label for="phone" class="form-label">Telepon</label>
        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $patient->phone) }}" required>
    </div>
    <a href="{{ route('patients.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection