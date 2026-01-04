<?php

namespace App\Filament\Resources;

use App\Filament\Resources\PengaduanResource\Pages;
use App\Models\Pengaduan;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Filament\Forms\Components\Section;
use Filament\Forms\Components\Grid;

class PengaduanResource extends Resource
{
    protected static ?string $model = Pengaduan::class;
    protected static ?string $navigationGroup = 'Manajemen Data';
    protected static ?int $navigationSort = 6;
    protected static ?string $navigationIcon = 'heroicon-o-megaphone';
    protected static ?string $navigationLabel = 'Aduan Warga';
    protected static ?string $pluralModelLabel = 'Data Aduan';

    public static function getNavigationBadge(): ?string
    {
        return static::getModel()::where('status', 'menunggu')->count() ? (string) static::getModel()::where('status', 'menunggu')->count() : null;
    }

    // Warna badge notifikasi di sidebar
    public static function getNavigationBadgeColor(): ?string
    {
        return static::getModel()::where('status', 'menunggu')->count() > 0 ? 'warning' : 'primary';
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Grid::make(3) // Membagi layout menjadi 3 kolom
                    ->schema([
                        // BAGIAN KIRI: FOTO BUKTI (Mengambil 1 kolom)
                        Section::make('Bukti Foto')
                            ->columnSpan(1)
                            ->schema([
                                Forms\Components\FileUpload::make('gambar')
                                    ->image()
                                    ->disk('public') // Sesuaikan dengan controller API
                                    ->directory('aduan_images')
                                    ->visibility('public')
                                    ->imagePreviewHeight('300')
                                    ->openable() // Bisa diklik untuk zoom
                                    ->downloadable() // Bisa didownload admin
                                    ->deletable(false) // Admin sebaiknya tidak menghapus bukti
                                    ->label('Foto Kejadian'),
                            ]),

                        // BAGIAN KANAN: DETAIL ADUAN (Mengambil 2 kolom)
                        Section::make('Detail Laporan')
                            ->columnSpan(2)
                            ->schema([
                                Grid::make(2)
                                    ->schema([
                                        Forms\Components\TextInput::make('nama_warga')
                                            ->label('Nama Pelapor')
                                            ->required()
                                            ->readOnly(), // Read only agar data asli terjaga

                                        Forms\Components\TextInput::make('blok_rumah')
                                            ->label('Blok / Lokasi')
                                            ->required()
                                            ->readOnly(),
                                    ]),

                                Forms\Components\Textarea::make('isi_aduan')
                                    ->label('Isi Keluhan')
                                    ->rows(5)
                                    ->readOnly()
                                    ->columnSpanFull(),

                                // Ganti Select dengan ToggleButtons
                                Forms\Components\ToggleButtons::make('status')
                                    ->label('Status Penanganan')
                                    ->options([
                                        'menunggu' => 'Menunggu Konfirmasi',
                                        'diproses' => 'Sedang Diproses',
                                        'selesai'  => 'Selesai',
                                    ])
                                    ->colors([
                                        'menunggu' => 'warning',
                                        'diproses' => 'info',
                                        'selesai'  => 'success',
                                    ])
                                    ->icons([
                                        'menunggu' => 'heroicon-o-clock',
                                        'diproses' => 'heroicon-o-arrow-path',
                                        'selesai'  => 'heroicon-o-check-circle',
                                    ])
                                    ->inline() // Agar tombolnya berjejer ke samping
                                    ->required(),
                                
                                Forms\Components\Placeholder::make('created_at')
                                    ->label('Waktu Laporan Masuk')
                                    ->content(fn (Pengaduan $record): string => $record->created_at->translatedFormat('d F Y, H:i WIB')),
                            ]),
                    ]),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('nama_warga')
                    ->label('Pelapor')
                    ->searchable()
                    ->sortable()
                    ->weight('bold')
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('blok_rumah')
                    ->label('Lokasi')
                    ->searchable()
                    ->alignCenter(),

                Tables\Columns\TextColumn::make('isi_aduan')
                    ->label('Isi Aduan')
                    ->limit(50) // Batasi teks agar tabel tidak kepanjangan
                    ->tooltip(function (Tables\Columns\TextColumn $column): ?string {
                        $state = $column->getState();
                        if (strlen($state) <= 50) {
                            return null;
                        }
                        return $state;
                    })
                    ->alignCenter(),

                Tables\Columns\ImageColumn::make('gambar')
                    ->label('Bukti')
                    ->disk('public')
                    ->circular()
                    ->alignCenter()
                    ->checkFileExistence(false), // Optimasi performa

                Tables\Columns\TextColumn::make('created_at')
                    ->label('Tanggal')
                    ->dateTime('d M Y')
                    ->sortable()
                    ->toggleable()
                    ->alignCenter(),


                Tables\Columns\TextColumn::make('status')
                    ->badge() // Tampilan seperti tombol kecil
                    ->color(fn (string $state): string => match ($state) {
                        'menunggu' => 'warning', // Kuning
                        'diproses' => 'info',    // Biru
                        'selesai' => 'success',  // Hijau
                        default => 'gray',
                    })
                    ->icon(fn (string $state): string => match ($state) {
                        'menunggu' => 'heroicon-o-clock',
                        'diproses' => 'heroicon-o-arrow-path',
                        'selesai' => 'heroicon-o-check-circle',
                        default => 'heroicon-o-question-mark-circle',
                    })
                    ->formatStateUsing(fn (string $state): string => ucfirst($state))
                    ->sortable()
                    ->alignCenter(),
            ])
            ->defaultSort('created_at', 'desc') // Yang terbaru paling atas
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'menunggu' => 'Menunggu',
                        'diproses' => 'Diproses',
                        'selesai' => 'Selesai',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(), // Aksi lihat detail modal
                Tables\Actions\EditAction::make(), // Aksi lihat detail modal
                // Tables\Actions\ViewAction::make(), // Aksi lihat detail modal
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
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
            'index' => Pages\ListPengaduans::route('/'),
            // 'create' => Pages\CreatePengaduan::route('/create'),
            'edit' => Pages\EditPengaduan::route('/{record}/edit'),
        ];
    }
}