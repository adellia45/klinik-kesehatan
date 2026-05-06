<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\Patient;
use App\Models\Disease;
use App\Models\OutpatientCare;
use App\Models\InpatientCare;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Menghitung jumlah data di setiap tabel
        $doctorsCount = Doctor::count();
        $patientsCount = Patient::count();
        $diseasesCount = Disease::count();
        $outpatientCaresCount = OutpatientCare::count();
        $inpatientCaresCount = InpatientCare::count();

        // Kirim data ke view
        return view('dashboard', compact(
            'doctorsCount',
            'patientsCount',
            'diseasesCount',
            'outpatientCaresCount',
            'inpatientCaresCount'
        ));
    }

    public function clearData()
{
    // Nonaktifkan pengecekan foreign key sementara
    \DB::statement('SET FOREIGN_KEY_CHECKS=0;');

    // Hapus data dan reset ID-nya menjadi 1 lagi
    InpatientCare::truncate();
    \DB::statement('ALTER TABLE inpatient_cares AUTO_INCREMENT = 1;');

    OutpatientCare::truncate();
    \DB::statement('ALTER TABLE outpatient_cares AUTO_INCREMENT = 1;');

    Patient::truncate();
    \DB::statement('ALTER TABLE patients AUTO_INCREMENT = 1;');

    Doctor::truncate();
    \DB::statement('ALTER TABLE doctors AUTO_INCREMENT = 1;');

    Disease::truncate();
    \DB::statement('ALTER TABLE diseases AUTO_INCREMENT = 1;');

    // Aktifkan kembali pengecekan foreign key
    \DB::statement('SET FOREIGN_KEY_CHECKS=1;');

    return redirect()->route('dashboard')->with('success', 'Semua data berhasil dihapus dan ID telah direset.');
}
}