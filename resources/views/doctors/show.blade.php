@extends('layouts.admin')
@section('header', 'Detail Dokter')

@section('content')
<div class="card">
    <div class="card-header">
        <h1>Detail Dokter</h1>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <td style="width: 150px;"><strong>ID</strong></td>
                <td>{{ $doctor->id }}</td>
            </tr>
            <tr>
                <td><strong>Nama Lengkap</strong></td>
                <td>{{ $doctor->name }}</td>
            </tr>
            <tr>
                <td><strong>Spesialisasi</strong></td>
                <td>{{ $doctor->specialization }}</td>
            </tr>
            <tr>
                <td><strong>Telepon</strong></td>
                <td>{{ $doctor->phone ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Alamat</strong></td>
                <td>{{ $doctor->address ?? '-' }}</td>
            </tr>
        </table>
    </div>
    <div class="card-footer">
        <a href="{{ route('doctors.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
        <a href="{{ route('doctors.edit', $doctor->id) }}" class="btn btn-warning">Edit Data</a>
    </div>
</div>
@endsection