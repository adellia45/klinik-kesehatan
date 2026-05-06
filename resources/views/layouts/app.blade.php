<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Klinik Kesehatan')</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Klinik Sehat</a>
            <div class="collapse navbar-collapse">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item"><a class="nav-link" href="{{ route('doctors.index') }}">Dokter</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('patients.index') }}">Pasien</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('diseases.index') }}">Penyakit</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('outpatient-cares.index') }}">Rawat Jalan</a></li>
                    <li class="nav-item"><a class="nav-link" href="{{ route('inpatient-cares.index') }}">Rawat Inap</a></li>
                </ul>
            </div>
        </div>
    </nav>

    <main class="container mt-4">
        <!-- Pesan Sukses -->
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-light text-center p-3 mt-5">
        <p>&copy; 2024 - Klinik Kesehatan Sederhana</p>
    </footer>
</body>
</html>