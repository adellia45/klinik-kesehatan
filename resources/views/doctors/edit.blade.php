@extends('layouts.app')

@section('title', 'Edit Dokter')

@section('content')
<h1>Edit Data Dokter</h1>
<form action="{{ route('doctors.update', $doctor->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Nama Lengkap</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $doctor->name) }}" required>
    </div>
    <div class="mb-3">
        <label for="specialization" class="form-label">Spesialisasi</label>
        <input type="text" class="form-control" id="specialization" name="specialization" value="{{ old('specialization', $doctor->specialization) }}" required>
    </div>
    <div class="mb-3">
        <label for="phone" class="form-label">Telepon</label>
        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone', $doctor->phone) }}">
    </div>
    <div class="mb-3">
        <label for="address" class="form-label">Alamat</label>
        <textarea class="form-control" id="address" name="address" rows="3">{{ old('address', $doctor->address) }}</textarea>
    </div>
    <a href="{{ route('doctors.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection