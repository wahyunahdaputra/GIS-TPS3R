<?php

namespace App\Filament\Pages;

use Filament\Pages\Dashboard as BaseDashboard;
use App\Filament\Widgets\MyAccountWidget; // <-- 1. Import AccountWidget bawaan
use App\Filament\Widgets\PetaLokasiWidget; // <-- 2. Import Widget Peta Anda

class Dashboard extends BaseDashboard
{
    /**
     * Mengatur layout dashboard hanya menjadi 1 kolom.
     */
    public function getColumns(): int
    {
        return 1;
    }

    /**
     * Mendaftarkan SEMUA widget yang ingin ditampilkan di sini.
     */
    public function getWidgets(): array
    {
        return [
            MyAccountWidget::class, // <-- 3. Daftarkan di sini
            PetaLokasiWidget::class, // <-- 4. Daftarkan juga di sini
        ];
    }
}