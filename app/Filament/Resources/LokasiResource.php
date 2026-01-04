<?php

namespace App\Filament\Resources;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use App\Filament\Resources\LokasiResource\Pages;
use App\Filament\Resources\LokasiResource\RelationManagers;
use App\Models\Lokasi;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class LokasiResource extends Resource
{
    protected static ?string $model = Lokasi::class;
    protected static ?string $recordTitleAttribute = 'nama_lokasi';
    protected static ?string $navigationGroup = 'Manajemen Data';
    protected static ?int $navigationSort = 3;
    protected static ?string $navigationIcon = 'heroicon-o-map-pin'; // Ikon Peta
    protected static ?string $pluralModelLabel = 'Data Lokasi Rumah Warga';
    protected static ?string $navigationLabel = 'Data Lokasi';
    protected static ?string $slug = 'lokasi';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('nama_lokasi')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('latitude')
                    ->required()
                    ->numeric(), // Hanya menerima angka
                Forms\Components\TextInput::make('longitude')
                    ->required()
                    ->numeric(), // Hanya menerima angka
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_lokasi')
                ->label('Nama Lokasi')
                ->searchable(),
                Tables\Columns\TextColumn::make('latitude')
                ->alignCenter(),
                Tables\Columns\TextColumn::make('longitude')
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
            // Relasi akan kita tambahkan di sini nanti
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListLokasi::route('/'),
            'create' => Pages\CreateLokasi::route('/create'),
            'edit' => Pages\EditLokasi::route('/{record}/edit'),
        ];
    }    
}
