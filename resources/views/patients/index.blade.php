@extends('layouts.admin')

@section('title', 'Data Pasien')
@section('header', 'Data Pasien')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Data Pasien</h1>
    <a href="{{ route('patients.create') }}" class="btn btn-primary">Tambah Pasien Baru</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama</th>
            <th>NIK</th>
            <th>Tanggal Lahir</th>
            <th>Jenis Kelamin</th>
            <th>Telepon</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($patients as $patient)
        <tr>
            <td>{{ $patient->name }}</td>
            <td>{{ $patient->nik }}</td>
            <td>{{ $patient->birth_date->format('d-m-Y') }}</td>
            <td>{{ $patient->gender }}</td>
            <td>{{ $patient->phone }}</td>
            <td>
                <a href="{{ route('patients.show', $patient->id) }}" class="btn btn-sm btn-info">Lihat</a>
                <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('patients.destroy', $patient->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="6" class="text-center">Belum ada data pasien.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection