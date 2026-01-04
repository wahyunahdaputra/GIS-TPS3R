<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use App\Models\Warga;
use App\Models\Lokasi;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class PublicWargaController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            'nama_warga' => 'required|string|max:255',
            'alamat'     => 'required|string|max:255',
            'no_hp'      => 'required|string|max:20',
            'latitude'   => 'required|numeric',
            'longitude'  => 'required|numeric',
            'gambar'     => 'required|image|mimes:jpeg,png,jpg|max:5120', // Max 5MB
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        try {
            DB::beginTransaction();

            // 2. Simpan Data Lokasi Terlebih Dahulu
            // (Asumsi tabel lokasis punya kolom nama_lokasi, latitude, longitude)
            $lokasi = Lokasi::create([
                'nama_lokasi' => 'Lokasi ' . $request->nama_warga,
                'latitude'    => $request->latitude,
                'longitude'   => $request->longitude,
            ]);

            // 3. Proses Upload Gambar
            $gambarPath = null;
            if ($request->hasFile('gambar')) {
                // Simpan ke storage/app/public/warga_images
                $gambarPath = $request->file('gambar')->store('warga_images', 'public');
            }

            $lastWarga = Warga::orderBy('id_warga', 'desc')->first();

            if ($lastWarga && preg_match('/ID-(\d+)/', $lastWarga->kode_warga, $matches)) {
                $newNumber = intval($matches[1]) + 1;
            } else {
                $newNumber = 1;
            }
            $kodeWargaOtomatis = 'ID-' . $newNumber;

            // 4. Simpan Data Warga
            Warga::create([
                'kode_warga' => $kodeWargaOtomatis,
                'nama_warga' => $request->nama_warga,
                'alamat'     => $request->alamat,
                'no_hp'      => $request->no_hp,
                'id_lokasi'  => $lokasi->id, // Hubungkan dengan lokasi yang baru dibuat
                'gambar'     => $gambarPath,
                // 'status'  => 'pending', // Opsional: jika Anda punya kolom status pendaftaran
            ]);

            DB::commit();

            return response()->json([
                'message' => 'Pendaftaran berhasil! Data Anda telah tersimpan.'
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'message' => 'Terjadi kesalahan saat menyimpan data.',
                'error'   => $e->getMessage() // Debugging only, jangan tampilkan di production
            ], 500);
        }
    }
}