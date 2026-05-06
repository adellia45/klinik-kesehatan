@extends('layouts.admin')

@section('header', 'Data Dokter')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Data Dokter</h1>
    <a href="{{ route('doctors.create') }}" class="btn btn-primary">Tambah Dokter Baru</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Nama</th>
            <th>Spesialisasi</th>
            <th>Telepon</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($doctors as $doctor)
        <tr>
            <td>{{ $doctor->id }}</td>
            <td>{{ $doctor->name }}</td>
            <td>{{ $doctor->specialization }}</td>
            <td>{{ $doctor->phone ?? '-' }}</td>
            <td>
                <a href="{{ route('doctors.show', $doctor->id) }}" class="btn btn-sm btn-info">Lihat</a>
                <a href="{{ route('doctors.edit', $doctor->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('doctors.destroy', $doctor->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Belum ada data dokter.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection