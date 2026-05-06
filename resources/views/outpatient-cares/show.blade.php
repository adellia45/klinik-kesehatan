@extends('layouts.admin')

@section('title', 'Detail Rawat Jalan')
@section('header', 'Detail Rawat Jalan')

@section('content')
<div class="card">
    <div class="card-header">
        <h1>Detail Rawat Jalan</h1>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <td style="width: 200px;"><strong>Nama Pasien</strong></td>
                <td>{{ $outpatientCare->patient->name }}</td>
            </tr>
            <tr>
                <td><strong>Dokter</strong></td>
                <td>{{ $outpatientCare->doctor->name }}</td>
            </tr>
            <tr>
                <td><strong>Penyakit</strong></td>
                <td>{{ $outpatientCare->disease->name }}</td>
            </tr>
            <tr>
                <td><strong>Tanggal Periksa</strong></td>
                <td>{{ $outpatientCare->check_in_date->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <td><strong>Gejala</strong></td>
                <td>{{ $outpatientCare->symptoms }}</td>
            </tr>
            <tr>
                <td><strong>Diagnosis</strong></td>
                <td>{{ $outpatientCare->diagnosis ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Tindakan/Obatan</strong></td>
                <td>{{ $outpatientCare->treatment ?? '-' }}</td>
            </tr>
            <tr>
                <td><strong>Biaya</strong></td>
                <td>{{ 'Rp ' . number_format($outpatientCare->cost, 0, ',', '.') }}</td>
            </tr>
        </table>
    </div>
    <div class="card-footer">
        <a href="{{ route('outpatient-cares.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
        <a href="{{ route('outpatient-cares.edit', $outpatientCare->id) }}" class="btn btn-warning">Edit Data</a>
    </div>
</div>
@endsection