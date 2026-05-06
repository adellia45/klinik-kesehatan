@extends('layouts.admin')

@section('title', 'Detail Pasien')
@section('header', 'Detail Pasien')

@section('content')
<div class="card">
    <div class="card-header">
        <h1>Detail Pasien</h1>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <td style="width: 150px;"><strong>Nama Lengkap</strong></td>
                <td>{{ $patient->name }}</td>
            </tr>
            <tr>
                <td><strong>NIK</strong></td>
                <td>{{ $patient->nik }}</td>
            </tr>
            <tr>
                <td><strong>Tanggal Lahir</strong></td>
                <td>{{ $patient->birth_date->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <td><strong>Jenis Kelamin</strong></td>
                <td>{{ $patient->gender }}</td>
            </tr>
            <tr>
                <td><strong>Alamat</strong></td>
                <td>{{ $patient->address }}</td>
            </tr>
            <tr>
                <td><strong>Telepon</strong></td>
                <td>{{ $patient->phone }}</td>
            </tr>
        </table>
    </div>
    <div class="card-footer">
        <a href="{{ route('patients.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
        <a href="{{ route('patients.edit', $patient->id) }}" class="btn btn-warning">Edit Data</a>
    </div>
</div>
@endsection