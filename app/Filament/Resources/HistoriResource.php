<?php

namespace App\Filament\Resources;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use App\Filament\Resources\HistoriResource\Pages;
use App\Filament\Resources\HistoriResource\RelationManagers;
use App\Models\Histori;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class HistoriResource extends Resource
{
    protected static ?string $model = Histori::class;
    protected static ?string $navigationGroup = 'Manajemen Data';
    protected static ?int $navigationSort = 5;
    protected static ?string $navigationIcon = 'heroicon-o-clock';
    protected static ?string $pluralModelLabel = 'Histori Pengangkutan Sampah';
    protected static ?string $navigationLabel = 'Histori Pengangkutan';
    protected static ?string $slug = 'histori';

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name') 
                    ->label('Nama Petugas')
                    ->searchable(),
                Tables\Columns\TextColumn::make('sampah.warga.nama_warga')
                    ->label('Nama Warga')
                    ->searchable(),
                Tables\Columns\TextColumn::make('sampah.jenis_sampah')
                    ->label('Jenis Sampah')
                    ->badge()
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal & Waktu Pengangkutan')
                    ->dateTime('j M Y, H:i:s')
                    ->timezone('Asia/Makassar')
                    ->suffix(' - WITA')
                    ->sortable()
                    ->alignCenter(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\DeleteAction::make()
                ->label('Hapus'),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make()
                    ->label('Hapus yang dipilih'),
                ])
                ->label('Pilih Semua'),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListHistori::route('/'),
        ];
    }    
}
