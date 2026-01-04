<?php

namespace Database\Seeders;

use App\Models\Warga;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class WargaSeeder extends Seeder
{
    public function run(): void
    {
        $csvFile = File::get(database_path('seeders/csv/wargas.csv'));
        $fileContent = preg_replace('~\R~u', "\n", $csvFile);

        $rows = array_map(function($line) {
            return str_getcsv($line, ';');
        }, explode("\n", $fileContent));

        foreach ($rows as $row) {
            // Lewati baris yang tidak valid atau kosong. 
            // Minimal harus ada nama warga di kolom ke-3 (indeks 2)
            if (!isset($row[2]) || empty(trim($row[2]))) {
                continue;
            }

            Warga::updateOrCreate(
                ['kode_warga' => trim($row[1])], // Kolom B (indeks 1) adalah kode_warga
                [
                    'nama_warga' => trim($row[2]),    // Kolom C (indeks 2) adalah Nama
                    'alamat'     => trim($row[3]),    // Kolom D (indeks 3) adalah Blok/Alamat
                    'rw'         => trim($row[4]),    // Kolom E (indeks 4) adalah RW
                    
                    // Gunakan null coalescing operator (??) untuk menangani baris yang kosong
                    'latitude'   => trim($row[5] ?? null), // Kolom F (indeks 5) adalah Latitude
                    'longitude'  => trim($row[6] ?? null), // Kolom G (indeks 6) adalah Longitude
                    
                    'no_hp'      => '000000',
                ]
            );
        }
    }
}