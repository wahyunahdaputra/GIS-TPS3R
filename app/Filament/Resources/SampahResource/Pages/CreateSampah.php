<?php

namespace App\Filament\Resources\SampahResource\Pages;

use App\Filament\Resources\SampahResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;
use App\Models\Warga; // <-- Import model Warga
use App\Models\Histori; // +++ IMPORT MODEL HISTORI +++
use Illuminate\Support\Facades\Auth; // +++ IMPORT FUNGSI AUTENTIKASI +++

class CreateSampah extends CreateRecord
{
    protected static string $resource = SampahResource::class;

    // Judul dan breadcrumb halaman
    protected static ?string $title = 'Catat Sampah Baru';
    protected static ?string $breadcrumb = 'Catat Baru';

    // Tombol di form
    protected function getFormActions(): array
    {
        return [
            // Beri nama unik, misal 'save' dan definisikan aksinya
            Actions\CreateAction::make('save') // <-- BERI NAMA UNIK DI SINI
                ->label('Simpan Catatan')
                ->action('create'), // <-- Tunjuk ke metode 'create' bawaan

            Actions\CreateAction::make('createAnother')
                ->label('Simpan & Tambah Lagi')
                ->action('createAnother') 
                ->color('gray'),

            Actions\Action::make('cancel')
                ->label('Batal')
                ->url($this->getResource()::getUrl('index'))
                ->color('gray'),
        ];
    }
    
    // Otomatis mengisi id_lokasi sebelum menyimpan
    protected function mutateDataBeforeCreate(array $data): array
    {
        // ... (logika id_lokasi Anda tetap sama) ...
        $wargaId = $data['id_warga'];
        $warga = Warga::find($wargaId);
        if ($warga) {
            $data['id_lokasi'] = $warga->id_lokasi;
        } else {
             $data['id_lokasi'] = null;
             \Log::error("Warga dengan ID {$wargaId} tidak ditemukan saat mencatat sampah.");
        }
        return $data;
    }

    // +++ TAMBAHKAN FUNGSI INI UNTUK MEMBUAT HISTORI +++
    protected function afterCreate(): void
    {
        // Ambil data Sampah yang baru saja dibuat
        $sampah = $this->record;

        // Ambil ID user yang sedang login
        $userId = Auth::id();

        // Pastikan user login sebelum membuat histori
        if ($userId && $sampah) {
            // Buat entri baru di tabel Histori
            Histori::create([
                'id_sampah' => $sampah->id, // Ambil ID dari sampah yang baru dibuat
                'user_id' => $userId,         // Gunakan ID user yang login
                'tgl_pengangkutan' => now(),  // Gunakan waktu saat ini
            ]);
        } else {
            // Handle jika user tidak login atau $sampah null (seharusnya tidak terjadi)
            \Log::error("Gagal membuat histori: User tidak login atau data Sampah tidak valid.");
        }
    }

    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index');
    }
}