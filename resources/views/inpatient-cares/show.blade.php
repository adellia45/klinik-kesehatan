@extends('layouts.admin')

@section('title', 'Detail Rawat Inap')
@section('header', 'Detail Rawat Inap')

@section('content')
<div class="card">
    <div class="card-header">
        <h1>Detail Rawat Inap</h1>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <td style="width: 200px;"><strong>Nama Pasien</strong></td>
                <td>{{ $inpatientCare->patient->name }}</td>
            </tr>
            <tr>
                <td><strong>Dokter Penanggung Jawab</strong></td>
                <td>{{ $inpatientCare->doctor->name }}</td>
            </tr>
            <tr>
                <td><strong>Penyakit</strong></td>
                <td>{{ $inpatientCare->disease->name }}</td>
            </tr>
            <tr>
                <td><strong>Tanggal Masuk</strong></td>
                <td>{{ $inpatientCare->admission_date->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <td><strong>Tanggal Keluar</strong></td>
                <td>{{ $inpatientCare->discharge_date ? $inpatientCare->discharge_date->format('d-m-Y') : 'Masih Dirawat' }}</td>
            </tr>
            <tr>
                <td><strong>Nomor Ruangan</strong></td>
                <td>{{ $inpatientCare->room_number }}</td>
            </tr>
            <tr>
                <td><strong>Total Biaya</strong></td>
                <td>{{ 'Rp ' . number_format($inpatientCare->total_cost, 0, ',', '.') }}</td>
            </tr>
            <tr>
                <td><strong>Catatan</strong></td>
                <td>{{ $inpatientCare->notes ?? '-' }}</td>
            </tr>
        </table>
    </div>
    <div class="card-footer">
        <a href="{{ route('inpatient-cares.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
        <a href="{{ route('inpatient-cares.edit', $inpatientCare->id) }}" class="btn btn-warning">Edit Data</a>
    </div>
</div>
@endsection