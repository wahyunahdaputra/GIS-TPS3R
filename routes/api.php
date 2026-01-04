<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\PublicWargaController;
use App\Http\Controllers\Api\PengaduanController;
use App\Models\Lokasi; // <-- Tambahkan ini
use App\Models\Warga;
use App\Models\Histori;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::get('/warga', function () {
    
    $wargaDenganLokasi = Warga::with('lokasi') // 1. Eager load relasi 'lokasi'
        ->whereHas('lokasi', function ($query) { // 2. Filter hanya warga yang PUNYA lokasi
            $query->whereNotNull('latitude')->where('latitude', '!=', '')
                  ->whereNotNull('longitude')->where('longitude', '!=', '');
        })
        ->addSelect([ 
            'tgl_pengangkutan_terbaru' => Histori::select('historis.tgl_pengangkutan') // Tentukan tabelnya
                // --- INI PERBAIKANNYA ---
                ->join('sampahs', 'historis.id_sampah', '=', 'sampahs.id') // 1. Join Histori ke Sampah
                ->whereColumn('sampahs.id_warga', 'wargas.id_warga') // 2. Hubungkan Sampah ke Warga
                // --- AKHIR PERBAIKAN ---
                ->orderBy('historis.tgl_pengangkutan', 'desc')
                ->limit(1)
        ])
        ->get();

    // 5. Format data agar "flat" (datar) sesuai harapan React
    $formattedData = $wargaDenganLokasi->map(function ($warga) {
        
        // Cek jika relasi lokasi tidak ada (seharusnya tidak terjadi karena whereHas)
        if (!$warga->lokasi) {
            return null;
        }

        return [
            // Data dari tabel Warga
            'id_warga' => $warga->id_warga, // Pastikan ini nama kolom ID Anda
            'nama_warga' => $warga->nama_warga,
            'nama_lokasi' => $warga->nama_warga, // Alias untuk Peta
            'alamat' => $warga->alamat,
            'rw' => $warga->rw, // Untuk tabel data warga
            'gambar' => $warga->gambar,

            // Data dari relasi Lokasi
            'latitude' => (float) str_replace(',', '.', $warga->lokasi->latitude),
            'longitude' => (float) str_replace(',', '.', $warga->lokasi->longitude),
            
            // Data dari Subquery
            'tgl_pengangkutan' => $warga->tgl_pengangkutan_terbaru // <-- INI DIA
        ];
    })->filter(); // Hapus data null jika ada

    return response()->json($formattedData);
});

// TAMBAHKAN RUTE INI
Route::get('/lokasi', function () {
    return Lokasi::all();
});

Route::get('/dashboard-summary', [DashboardController::class, 'getSummary']);

Route::post('/warga/register', [PublicWargaController::class, 'store']);

Route::post('/pengaduan', [PengaduanController::class, 'store']);

