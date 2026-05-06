@extends('layouts.admin')

@section('title', 'Detail Penyakit')
@section('header', 'Detail Penyakit')

@section('content')
<div class="card">
    <div class="card-header">
        <h1>Detail Penyakit</h1>
    </div>
    <div class="card-body">
        <table class="table table-borderless">
            <tr>
                <td style="width: 150px;"><strong>Nama Penyakit</strong></td>
                <td>{{ $disease->name }}</td>
            </tr>
            <tr>
                <td><strong>Kategori</strong></td>
                <td>{{ $disease->category }}</td>
            </tr>
            <tr>
                <td><strong>Deskripsi</strong></td>
                <td>{{ $disease->description ?? 'Tidak ada deskripsi.' }}</td>
            </tr>
        </table>
    </div>
    <div class="card-footer">
        <a href="{{ route('diseases.index') }}" class="btn btn-secondary">Kembali ke Daftar</a>
        <a href="{{ route('diseases.edit', $disease->id) }}" class="btn btn-warning">Edit Data</a>
    </div>
</div>
@endsection