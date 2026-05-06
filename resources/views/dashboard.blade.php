@extends('layouts.admin')

@section('title', 'Dashboard Klinik')
@section('header', 'Ringkasan Data Rumah Sakit')

@section('content')
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Dokter</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $doctorsCount }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-user-md fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Pasien</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $patientsCount }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-users fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-info shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Penyakit</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $diseasesCount }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-virus fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Rawat Jalan</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $outpatientCaresCount }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-procedures fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Card untuk Rawat Inap dan Hapus Data -->
<div class="row">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Rawat Inap</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $inpatientCaresCount }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-bed fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8 mb-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <p class="mb-2">Gunakan tombol di bawah ini untuk menghapus SEMUA data dari klinik. Tindakan ini tidak dapat dibatalkan.</p>
                <form action="{{ route('dashboard.clear') }}" method="POST" onsubmit="return confirm('APAKAH ANDA YAKIN? Ini akan menghapus semua data dokter, pasien, penyakit, dan rekam medis.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash-alt"></i> Hapus Semua Data
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Tambahkan Font Awesome agar ikon muncul -->
<script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
@endsection