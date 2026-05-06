@extends('layouts.admin')

@section('title', 'Edit Penyakit')
@section('header', 'Edit Data Penyakit')

@section('content')
<h1>Edit Data Penyakit</h1>
<form action="{{ route('diseases.update', $disease->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label for="name" class="form-label">Nama Penyakit</label>
        <input type="text" class="form-control" id="name" name="name" value="{{ old('name', $disease->name) }}" required>
    </div>
    <div class="mb-3">
        <label for="category" class="form-label">Kategori</label>
        <input type="text" class="form-control" id="category" name="category" value="{{ old('category', $disease->category) }}" required>
    </div>
    <div class="mb-3">
        <label for="description" class="form-label">Deskripsi</label>
        <textarea class="form-control" id="description" name="description" rows="4">{{ old('description', $disease->description) }}</textarea>
    </div>
    <a href="{{ route('diseases.index') }}" class="btn btn-secondary">Batal</a>
    <button type="submit" class="btn btn-primary">Update</button>
</form>
@endsection