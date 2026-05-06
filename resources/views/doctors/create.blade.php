@extends('layouts.admin')

@section('title', 'Tambah Dokter')
@section('header', 'Tambah Data Dokter')

@section('content')
<h1>Tambah Dokter Baru</h1>
<form action="{{ route('doctors.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Nama Lengkap</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
    </div>
    <div class="mb-3">
        <label for="specialization" class="form-label">Spesialisasi</label>
        <input type="text" class="form-control" id="specialization" name="specialization" value="{{ old('specialization') }}" required>
    </div>
    <div class="mb-3">
        <label for="phone" class="form-label">Telepon</label>
        <input type="text" class="form-control" id="phone" name="phone" value="{{ old('phone') }}">
    </div>
    <div class="mb-3">
        <label for="address" class="form-label">Alamat</label>
        <textarea class="form-control" id="address" name="address" rows="3">{{ old('address') }}</textarea>
    </div>
    <a href="{{ route('doctors.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
@endsection