<?php

namespace App\Filament\Resources;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use App\Filament\Resources\SampahResource\Pages;
use App\Filament\Resources\SampahResource\RelationManagers;
use App\Models\Sampah;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class SampahResource extends Resource
{
    protected static ?string $model = Sampah::class;
    protected static ?string $recordTitleAttribute = 'jenis_sampah';
    protected static ?string $navigationGroup = 'Manajemen Data';
    protected static ?int $navigationSort = 4;
    protected static ?string $navigationIcon = 'heroicon-o-trash';
    protected static ?string $pluralModelLabel = 'Data Sampah Warga';
    protected static ?string $navigationLabel = 'Data Sampah';
    protected static ?string $breadcrumb = 'Daftar Sampah Warga';
    protected static ?string $slug = 'sampah';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('id_warga')
                    ->label('Nama Warga')
                    ->placeholder('Pilih nama warga...')
                    ->relationship('warga', 'nama_warga') // Menampilkan nama warga
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('id_lokasi')
                    ->label('Lokasi Warga')
                    ->placeholder('Pilih lokasi warga...')
                    ->relationship('lokasi', 'nama_lokasi') // Menampilkan nama lokasi
                    ->searchable()
                    ->preload()
                    ->required(),
                Forms\Components\Select::make('jenis_sampah')
                    ->label('Jenis Sampah')
                    ->placeholder('Pilih jenis sampah...')
                    ->options([ // Opsi jenis sampah
                        'organik' => 'Organik',
                        'anorganik' => 'Anorganik',
                        'B3' => 'B3 (Bahan Berbahaya & Beracun)',
                    ])
                    ->required(),
                Forms\Components\Select::make('status')
                    ->label('Status Sampah')
                    ->placeholder('Status sampah...')
                    ->options([
                        'belum diangkut' => 'Belum Diangkut',
                        'sudah diangkut' => 'Sudah Diangkut',
                    ])
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('warga.nama_warga')
                ->label('Nama Warga')
                ->searchable()
                ->sortable(),
                Tables\Columns\TextColumn::make('lokasi.nama_lokasi')
                ->searchable()
                ->sortable(),
                Tables\Columns\TextColumn::make('jenis_sampah')
                ->label('Jenis Sampah')
                ->badge()
                ->alignCenter(),
                Tables\Columns\TextColumn::make('status')
                    ->label('Status Pengangkutan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'belum diangkut' => 'warning',
                        'sudah diangkut' => 'success',
                    })
                    ->alignCenter(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ])
                ->label('Pilih Semua'),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSampah::route('/'),
            'create' => Pages\CreateSampah::route('/create'),
            'edit' => Pages\EditSampah::route('/{record}/edit'),
        ];
    }    
}
