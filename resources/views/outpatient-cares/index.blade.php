@extends('layouts.admin')

@section('title', 'Data Rawat Jalan')
@section('header', 'Data Rawat Jalan')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Data Rawat Jalan</h1>
    <a href="{{ route('outpatient-cares.create') }}" class="btn btn-primary">Tambah Data Rawat Jalan</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Tanggal Periksa</th>
            <th>Nama Pasien</th>
            <th>Dokter</th>
            <th>Diagnosis</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($outpatientCares as $care)
        <tr>
            <td>{{ $care->check_in_date->format('d-m-Y') }}</td>
            <!-- INI YANG BERUBAH: Mengakses data relasi -->
            <td>{{ $care->patient->name }}</td>
            <td>{{ $care->doctor->name }}</td>
            <td>{{ $care->disease->name }}</td>
            <td>
                <a href="{{ route('outpatient-cares.show', $care->id) }}" class="btn btn-sm btn-info">Lihat</a>
                <a href="{{ route('outpatient-cares.edit', $care->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('outpatient-cares.destroy', $care->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Belum ada data rawat jalan.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection