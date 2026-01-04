<?php

namespace App\Filament\Resources;

use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use App\Filament\Resources\WargaResource\Pages;
use App\Filament\Resources\WargaResource\RelationManagers;
use App\Models\Warga;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\TextInput;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;


class WargaResource extends Resource
{
    protected static ?string $model = Warga::class;
    protected static ?string $recordTitleAttribute = 'nama_warga';
    protected static ?string $navigationGroup = 'Manajemen Data';
    protected static ?int $navigationSort = 2;
    protected static ?string $navigationIcon = 'heroicon-o-users';
    protected static ?string $pluralModelLabel = 'Data Warga Perumahan Dosen UHO';
    protected static ?string $navigationLabel = 'Data Warga';
    protected static ?string $breadcrumb = 'Daftar Warga';
    protected static ?string $slug = 'warga';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Section::make('Data Warga')
                ->description('Masukkan data warga sesuai form.')
                ->schema([
                Forms\Components\TextInput::make('nama_warga')
                    ->label('Nama Warga')
                    ->placeholder('Nama warga...')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('rw')
                    ->label('Nomor RW')
                    ->placeholder('Contoh: RW-01')
                    ->required()
                    ->maxLength(255),
                    Forms\Components\Textarea::make('alamat')
                    ->label('Alamat (Blok Rumah)')
                    ->placeholder('Contoh: Blok A/1')
                    ->required()
                    ->maxLength(65535)
                    ->rows(3),
                    Forms\Components\FileUpload::make('gambar')
                    ->label('Foto Rumah')
                    ->disk('public')
                    ->directory('warga_images') // <-- Ini akan menyimpan path lengkap
                    ->image()
                    ->visibility('private') // Maksimal ukuran 2MB (opsional)
                    ->required(), // Jika gambar wajib diupload
                ])->columns(2),

                Section::make('Koordinat Peta')
                    ->description('Masukkan koordinat Latitude dan Longitude untuk menandai lokasi di peta, silakan ambil di Google Maps.')
                    ->schema([
                        TextInput::make('latitude')
                            ->placeholder('Contoh: -4,0077056')
                            ->numeric()
                            ->required(),
                            // Penting: agar Filament tidak mencoba menyimpan ini langsung ke tabel 'lokasi_faskes',
                        TextInput::make('longitude')
                            ->placeholder('Contoh: 122,5281854')
                            ->numeric()
                            ->required(),
                    ])->columns(2),
                // Forms\Components\TextInput::make('no_hp')
                //     ->required()
                //     ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('id_warga')
                    ->label('No.')
                    ->sortable(), 
                Tables\Columns\TextColumn::make('kode_warga')
                    ->label('ID Warga')
                    ->searchable()
                    ->sortable()
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('nama_warga')
                    ->label('Nama Warga')
                    ->searchable(),
                    Tables\Columns\TextColumn::make('alamat')
                    ->label('Alamat')
                    ->searchable()
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('rw')
                    ->label('RW')
                    ->searchable()
                    ->alignCenter(),
                // Tables\Columns\TextColumn::make('no_hp')
                //     ->label('No. Hp')
                //     ->searchable(),
                Tables\Columns\ImageColumn::make('gambar')
                    ->label('Foto Rumah')
                    ->disk('public')
                    ->size(60)
                    ->alignCenter(),
                Tables\Columns\TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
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
            'index' => Pages\ListWarga::route('/'),
            'create' => Pages\CreateWarga::route('/create'),
            'edit' => Pages\EditWarga::route('/{record}/edit'),
        ];
    }
}
