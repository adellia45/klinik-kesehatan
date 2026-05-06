<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Dashboard Rumah Sakit Sejahtera')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    <style>
    .sidebar {
        min-height: 100vh;
        background-color: #ffffff; /* Warna putih untuk sidebar */
        border-right: 1px solid #dee2e6; /* Garis pembatas */
    }
    .sidebar .nav-link {
        color: rgba(0, 0, 0, 0.7);
        border-radius: 0.25rem;
        margin: 2px 8px;
    }
    .sidebar .nav-link:hover, .sidebar .nav-link.active {
        color: #fff;
        background-color: var(--hijau-utama); /* Warna hijau untuk menu aktif */
    }
    .main-content {
        background-color: #f8f9fa;
    }
</style>
</head>
<body>
<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
            <div class="position-sticky pt-3">
                <a href="{{ route('dashboard') }}" class="d-flex align-items-center mb-3 mb-md-0 me-md-auto text-black text-decoration-none">
                    <span class="fs-4">Rumah Sakit Sejahtera</span>
                </a>
                <hr>
                <ul class="nav nav-pills flex-column mb-auto">
                    <li class="nav-item">
                        <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('doctors.index') }}" class="nav-link {{ request()->routeIs('doctors.*') ? 'active' : '' }}">
                            Dokter
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('patients.index') }}" class="nav-link {{ request()->routeIs('patients.*') ? 'active' : '' }}">
                            Pasien
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('diseases.index') }}" class="nav-link {{ request()->routeIs('diseases.*') ? 'active' : '' }}">
                            Penyakit
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('outpatient-cares.index') }}" class="nav-link {{ request()->routeIs('outpatient-cares.*') ? 'active' : '' }}">
                            Rawat Jalan
                        </a>
                    </li>
                    <li>
                        <a href="{{ route('inpatient-cares.index') }}" class="nav-link {{ request()->routeIs('inpatient-cares.*') ? 'active' : '' }}">
                            Rawat Inap
                        </a>
                    </li>
                </ul>
            </div>
        </nav>

        <!-- Main Content -->
        <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
            <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">@yield('header', 'Dashboard')</h1>
            </div>

            <!-- Pesan Sukses -->
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            @yield('content')
        </main>
    </div>
</div>
</body>
</html>