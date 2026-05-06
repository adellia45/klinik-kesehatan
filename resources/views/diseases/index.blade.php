@extends('layouts.admin')

@section('title', 'Data Penyakit')
@section('header', 'Data Penyakit')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Data Penyakit</h1>
    <a href="{{ route('diseases.create') }}" class="btn btn-primary">Tambah Penyakit Baru</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama Penyakit</th>
            <th>Kategori</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($diseases as $disease)
        <tr>
            <td>{{ $disease->name }}</td>
            <td>{{ $disease->category }}</td>
            <td>
                <a href="{{ route('diseases.show', $disease->id) }}" class="btn btn-sm btn-info">Lihat</a>
                <a href="{{ route('diseases.edit', $disease->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('diseases.destroy', $disease->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="3" class="text-center">Belum ada data penyakit.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection