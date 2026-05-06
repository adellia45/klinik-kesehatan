@extends('layouts.admin')

@section('title', 'Tambah Penyakit')
@section('header', 'Tambah Data Penyakit')

@section('content')
<h1>Tambah Penyakit Baru</h1>
<form action="{{ route('diseases.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label for="name" class="form-label">Nama Penyakit</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name') }}" required>
    </div>
    <div class="mb-3">
        <label for="category" class="form-label">Kategori</label>
        <input type="text" class="form-control" id="category" name="category" value="{{ old('category') }}" placeholder="Contoh: Infeksi, Degeneratif, dll" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea class="form-control" id="description" name="description" rows="4">{{ old('description') }}</textarea>
    </div>
    <a href="{{ route('diseases.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
@endsection