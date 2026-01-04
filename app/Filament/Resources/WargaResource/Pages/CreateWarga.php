<?php

namespace App\Filament\Resources\WargaResource\Pages;

use App\Filament\Resources\WargaResource;
use Filament\Actions;
use Filament\Resources\Pages\CreateRecord;

class CreateWarga extends CreateRecord
{
    protected static string $resource = WargaResource::class;

    // +++ Ubah Judul Halaman +++
    protected static ?string $title = 'Tambah Warga Baru'; // Ganti 'Create Warga'
    protected static ?string $breadcrumb = 'Tambah Data';

    // +++ Ubah Teks Tombol Create (Main Button) +++
    protected function getFormActions(): array
    {
        return [
            Actions\CreateAction::make()
                ->label('Simpan Data Warga'), // Mengubah teks tombol 'Create'
            Actions\CreateAction::make('createAnother')
                ->label('Simpan & Tambah Lainnya') // Mengubah teks tombol 'Create & create another'
                ->action('createAnother')
                ->color('gray'), // Biasanya warna abu-abu untuk tombol sekunder
            Actions\Action::make('cancel')
                ->label('Batal') // Mengubah teks tombol 'Cancel'
                ->url($this->getResource()::getUrl('index'))
                ->color('gray'),
        ];
    }
    
    // +++ Opsional: Redirect setelah membuat, bisa ke halaman list atau tetap di halaman create +++
    protected function getRedirectUrl(): string
    {
        return $this->getResource()::getUrl('index'); // Redirect ke halaman daftar setelah berhasil
    }

    protected function afterCreate(): void
    {
        // 'record' adalah data Warga yang baru saja Anda buat
        $warga = $this->record;

        // Sekarang, buat entri baru di tabel 'Lokasi'
        // Pastikan nama kolom di bawah ini sesuai dengan tabel 'lokasis' Anda
        Lokasi::create([
            'latitude'    => $warga->latitude,
            'longitude'   => $warga->longitude,
        ]);
    }
}