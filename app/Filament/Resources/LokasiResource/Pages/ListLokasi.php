<?php

namespace App\Filament\Resources\LokasiResource\Pages;

use App\Filament\Resources\LokasiResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListLokasi extends ListRecords
{
    protected static ?string $breadcrumb = 'Daftar Lokasi Warga';
    protected static string $resource = LokasiResource::class;

    // protected function getHeaderActions(): array
    // {
    //     // return [
    //     //     Actions\CreateAction::make(),
    //     // ];
    // }
}
