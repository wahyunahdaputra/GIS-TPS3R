<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Pengaduan;
use App\Models\User;
use Filament\Notifications\Notification; 
use Filament\Notifications\Actions\Action;
use Illuminate\Support\Facades\Validator;

class PengaduanController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi Input
        $validator = Validator::make($request->all(), [
            'nama_warga' => 'required|string|max:255',
            'blok_rumah' => 'required|string|max:255',
            'isi_aduan'  => 'required|string',
            'gambar'     => 'nullable|image|mimes:jpeg,png,jpg|max:5120', // Max 5MB
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // 2. Upload Gambar (Jika ada)
        $pathGambar = null;
        if ($request->hasFile('gambar')) {
            $pathGambar = $request->file('gambar')->store('aduan_images', 'public');
        }

        // 3. Simpan ke Database
        $pengaduan = Pengaduan::create([
            'nama_warga' => $request->nama_warga,
            'blok_rumah' => $request->blok_rumah,
            'isi_aduan'  => $request->isi_aduan,
            'gambar'     => $pathGambar,
            'status'     => 'menunggu'
        ]);

       $recipient = User::find(2); // Mencari user dengan ID 1

if ($recipient) {
    Notification::make()
        ->title('Aduan Warga Baru')
        ->body("{$request->nama_warga}: {$request->isi_aduan}")
        ->warning()
        ->actions([
            \Filament\Notifications\Actions\Action::make('lihat')
                ->button()
                ->url("/admin/pengaduans/{$pengaduan->id}/edit")
                ->markAsRead(),
        ])
        ->sendToDatabase($recipient);
}

        return response()->json([
            'message' => 'Aduan berhasil dikirim!',
            'data' => $pengaduan
        ], 201);
    }
}