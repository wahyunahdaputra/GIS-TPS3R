<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Warga;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage; // Import Storage facade

class WargaImageSeeder extends Seeder
{
    public function run(): void
    {
        // Path ke direktori gambar Anda di storage/app/public/
        $imageDirectoryRelative = 'warga_images'; // Path relatif
        $imageDirectoryFullPath = storage_path('app/public/' . $imageDirectoryRelative);

        // Pastikan direktori ada
        if (!File::isDirectory($imageDirectoryFullPath)) {
            $this->command->error("Direktori gambar tidak ditemukan: {$imageDirectoryFullPath}");
            return;
        }

        // Ambil semua nama file gambar dari direktori
        $allImageFiles = File::files($imageDirectoryFullPath);

        // Ambil semua data warga (lebih efisien ambil semua sekali)
        // Kita gunakan 'alamat' sebagai kunci agar pencarian lebih cepat
        $wargas = Warga::whereNotNull('alamat')->get()->keyBy('alamat');

        $this->command->info("Memulai pencocokan gambar untuk " . $wargas->count() . " warga...");
        $updatedCount = 0;
        $notFoundCount = 0;

        foreach ($allImageFiles as $file) {
            $filename = $file->getFilename(); // Contoh: "Blok A5.jpg"

            // 1. Parsing nama file untuk mendapatkan info Blok dan Nomor
            //    Regex ini mencari "Blok", lalu huruf (A-Z), lalu angka (0-9)
            if (preg_match('/^Blok\s([A-Z])(\d+)\.(jpg|jpeg|png|gif)$/i', $filename, $matches)) {
                $hurufBlok = strtoupper($matches[1]);
                $nomorBlok = $matches[2];
                
                // 2. Bentuk string alamat yang dicari di database
                //    PENTING: Sesuaikan format ini agar SAMA PERSIS dengan format
                //    di kolom 'alamat' database Anda (spasi, '/', dll).
                $targetAlamat = 'Blok ' . $hurufBlok . '/' . $nomorBlok; 

                // 3. Cari warga berdasarkan alamat yang cocok
                if (isset($wargas[$targetAlamat])) {
                    $warga = $wargas[$targetAlamat];

                    // 4. Update kolom gambar jika belum ada
                    if (is_null($warga->gambar)) {
                        $relativePath = $imageDirectoryRelative . '/' . $filename;
                        $warga->gambar = $relativePath;
                        $warga->save();
                        $this->command->info(" > Gambar {$filename} cocok -> {$warga->nama_warga} ({$targetAlamat})");
                        $updatedCount++;
                    } else {
                         $this->command->comment(" - Gambar {$filename} cocok, tapi warga {$warga->nama_warga} sudah punya gambar.");
                    }
                } else {
                    $this->command->warn(" ! Tidak ada warga ditemukan dengan alamat: {$targetAlamat} (dari file {$filename})");
                    $notFoundCount++;
                }
            } else {
                 $this->command->warn(" ? Format nama file tidak dikenali: {$filename}");
            }
        }

        $this->command->info("Selesai. {$updatedCount} gambar berhasil ditambahkan.");
        if ($notFoundCount > 0) {
            $this->command->warn("{$notFoundCount} gambar tidak menemukan data warga yang cocok.");
        }
    }
}