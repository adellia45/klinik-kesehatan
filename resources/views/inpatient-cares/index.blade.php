@extends('layouts.admin')

@section('title', 'Data Rawat Inap')
@section('header', 'Data Rawat Inap')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>Data Rawat Inap</h1>
    <a href="{{ route('inpatient-cares.create') }}" class="btn btn-primary">Tambah Data Rawat Inap</a>
</div>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nama Pasien</th>
            <th>Ruangan</th>
            <th>Tanggal Masuk</th>
            <th>Status</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($inpatientCares as $care)
        <tr>
            <td>{{ $care->patient->name }}</td>
            <td>{{ $care->room_number }}</td>
            <td>{{ $care->admission_date->format('d-m-Y') }}</td>
            <td>
                @if($care->discharge_date)
                    <span class="badge bg-success">Selesai</span>
                @else
                    <span class="badge bg-warning">Masih Dirawat</span>
                @endif
            </td>
            <td>
                <a href="{{ route('inpatient-cares.show', $care->id) }}" class="btn btn-sm btn-info">Lihat</a>
                <a href="{{ route('inpatient-cares.edit', $care->id) }}" class="btn btn-sm btn-warning">Edit</a>
                <form action="{{ route('inpatient-cares.destroy', $care->id) }}" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr>
            <td colspan="5" class="text-center">Belum ada data rawat inap.</td>
        </tr>
        @endforelse
    </tbody>
</table>
@endsection