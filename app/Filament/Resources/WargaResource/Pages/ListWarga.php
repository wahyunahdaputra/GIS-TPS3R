<?php

namespace App\Filament\Resources\WargaResource\Pages;

use App\Filament\Resources\WargaResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListWarga extends ListRecords
{
    protected static ?string $breadcrumb = 'Daftar Warga';
    protected static string $resource = WargaResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make()
            ->label('Tambah Data Warga')
            ->icon('heroicon-o-plus'),
        ];
    }
}
