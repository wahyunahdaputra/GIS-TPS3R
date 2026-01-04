<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function getSummary()
    {
        // 1. Jumlah Pelanggan
        // Asumsi: Pelanggan Anda ada di tabel 'data_warga' atau 'data_lokasi'
        $jumlahPelanggan = DB::table('data_warga')->count(); 

        // 2. Angkutan Harian (Logika dari sebelumnya)
        $totalLokasi = DB::table('data_lokasi')->count();
        $angkutanHariIni = DB::table('histori_sampah')
            ->whereDate('tgl_pengangkutan', Carbon::today())
            ->distinct('lokasi_id') // Sesuaikan 'lokasi_id' jika perlu
            ->count();

        $persentase = 0;
        if ($totalLokasi > 0) {
            $persentase = round(($angkutanHariIni / $totalLokasi) * 100);
        }

        // 3. Jumlah Armada
        // Asumsi: Anda punya tabel 'data_armada'
        $jumlahArmada = DB::table('data_armada')->count();
        // Jika statis, gunakan: $jumlahArmada = 1;

        // 4. Format data agar sesuai dengan frontend
        $data = [
            [
                'id' => 1,
                'title' => 'Jumlah Pelanggan',
                'description' => (string) $jumlahPelanggan, // ubah ke string
            ],
            [
                'id' => 2,
                'title' => 'Angkutan Harian',
                'description' => $persentase . '%', // hasil dinamis
            ],
            [
                'id' => 3,
                'title' => 'Jumlah Armada',
                'description' => (string) $jumlahArmada, // ubah ke string
            ],
        ];

        return response()->json($data);
    }
}