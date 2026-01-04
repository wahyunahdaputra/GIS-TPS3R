<?php

namespace App\Filament\Widgets;

use Filament\Widgets\Widget;
use App\Models\Warga;
use Filament\Notifications\Notification;
use App\Models\Histori;
use App\Models\Sampah;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Exception;

class PetaLokasiWidget extends Widget
{
    protected static string $view = 'filament.widgets.peta-lokasi-widget';

    public $allWarga = [];
    public $unvisitedWarga = [];
    public $isRouting = false; 
    public $currentSuggestedDestination = null;

    public function mount(): void
    {
        $this->refreshData();
    }

    public function refreshData(): void
    {
        $this->allWarga = $this->loadWargaData();
        $this->unvisitedWarga = array_values(array_filter($this->allWarga, function ($warga) {
            return !$warga['status_angkut_hari_ini'];
        }));
    }

    private function loadWargaData(): array
    {
        return Warga::with('lokasi')
            ->whereHas('lokasi', function ($query) {
                $query->whereNotNull('latitude')->whereNotNull('longitude');
            })
            ->get()
            ->map(function ($warga) {
                $latRaw = (string) $warga->lokasi->latitude;
                $lonRaw = (string) $warga->lokasi->longitude;

                $latClean = preg_replace('/[^0-9\.\-]/', '', str_replace(',', '.', trim($latRaw)));
                $lonClean = preg_replace('/[^0-9\.\-]/', '', str_replace(',', '.', trim($lonRaw)));

                $lat = (float) $latClean;
                $lon = (float) $lonClean;

                if (abs($lon) < abs($lat) && abs($lat) > 90) {
                     $temp = $lat; $lat = $lon; $lon = $temp;
                }
                if ($lon > 100 && $lat > 0) {
                    $lat = -1 * abs($lat);
                }

                if (abs($lat) < 0.00001 || abs($lon) < 0.00001) {
                    return null; 
                }

                $sudahDiangkutHariIni = Histori::query()
                    ->whereDate('tgl_pengangkutan', Carbon::today())
                    ->whereHas('sampah', function ($query) use ($warga) {
                        $query->where('id_warga', $warga->id_warga);
                    })
                    ->exists();

                return [
                    'id_warga'    => $warga->id_warga,
                    'nama_lokasi' => $warga->nama_warga,
                    'alamat'      => $warga->alamat,
                    'gambar'      => $warga->gambar,
                    'longitude'   => $lon,
                    'latitude'    => $lat,
                    'status_angkut_hari_ini' => $sudahDiangkutHariIni,
                ];
            })
            ->filter()->values()->toArray();
    }

    private function hitungJarak($lat1, $lon1, $lat2, $lon2)
    {
        $earthRadius = 6371; 
        $dLat = deg2rad($lat2 - $lat1);
        $dLon = deg2rad($lon2 - $lon1);
        $a = sin($dLat/2) * sin($dLat/2) +
             cos(deg2rad($lat1)) * cos(deg2rad($lat2)) *
             sin($dLon/2) * sin($dLon/2);
        $c = 2 * atan2(sqrt($a), sqrt(max(0, 1-$a))); 
        return $earthRadius * $c;
    }

    public function mulaiRuteDariGeolokasi($startLon, $startLat)
    {
        $this->isRouting = true;
        $this->refreshData();
        Log::info("START RUTE: $startLat, $startLon");
        
        $this->cariDanSetRuteSelanjutnya((float)$startLat, (float)$startLon);
    }

    private function cariDanSetRuteSelanjutnya($dariLat, $dariLon, $abaikanIdWarga = null)
    {
        $this->currentSuggestedDestination = null;

        $sisaKunjungan = collect($this->unvisitedWarga)->filter(function($w) use ($abaikanIdWarga) {
             return $abaikanIdWarga ? $w['id_warga'] != $abaikanIdWarga : true;
        });
        
        if ($sisaKunjungan->isEmpty()) {
            $this->isRouting = false;
            $this->dispatch('clear-directions-inputs');
            Notification::make()->title("Selesai!")->body("Semua titik hari ini telah dikunjungi.")->success()->send();
            return;
        }

        $terdekat = null;
        $minJarak = 9999999.0;

        foreach ($sisaKunjungan as $warga) {
            $jarak = $this->hitungJarak($dariLat, $dariLon, $warga['latitude'], $warga['longitude']);

            if ($jarak < $minJarak) {
                $minJarak = $jarak;
                $terdekat = $warga;
            }
        }

        if ($terdekat) {
            $this->currentSuggestedDestination = $terdekat;
            $jarakMeter = $minJarak * 1000;
            $jarakTeks = ($jarakMeter < 1000) ? number_format($jarakMeter, 0) . " m" : number_format($minJarak, 2) . " km";
            
            Notification::make()
                ->title("Tujuan Berikutnya")
                ->body("Ke: {$terdekat['nama_lokasi']} ({$jarakTeks})")
                ->info()
                ->send();

            $this->updateFrontendMap($dariLon, $dariLat);
        }
    }

    public function tandaiSudahDiangkut($idWarga, array $jenisSampahList, $currentLon, $currentLat)
    {
        $warga = Warga::find($idWarga);
        if (!$warga || empty($warga->id_lokasi)) {
                Notification::make()->title("Gagal: Data Warga Tidak Lengkap")->danger()->send();
                return;
        }

        if (empty($jenisSampahList)) {
            Notification::make()->title("Gagal")->danger()->body("Pilih minimal satu jenis sampah.")->send();
            return;
        }

        try {
        DB::beginTransaction();

        $jenisSampahCombined = implode(', ', $jenisSampahList);

        $sampah = Sampah::create([
            'id_warga' => $idWarga,
            'id_lokasi' => $warga->id_lokasi,
            'status' => 'sudah diangkut',
            'tanggal_masuk' => Carbon::now(),
            'jenis_sampah' => $jenisSampahCombined, 
        ]);

        Histori::create([
            'id_sampah' => $sampah->id,
            'tgl_pengangkutan' => Carbon::now(),
            'user_id' => auth()->id(), 
        ]);
        
        DB::commit();

        $jenisStringFormatted = implode(', ', array_map('ucfirst', $jenisSampahList));
        Notification::make()
            ->title("Sukses")
            ->success()
            ->body("Sampah ({$jenisStringFormatted}) milik {$warga->nama_warga} berhasil diangkut.")
            ->send();
            
            $this->refreshData();
            $this->dispatch('lokasi-updated', lokasiWarga: $this->allWarga);

            if ($this->isRouting) {
                $this->cariDanSetRuteSelanjutnya((float)$currentLat, (float)$currentLon, $idWarga);
            }

        } catch (Exception $e) {
            DB::rollBack();
            Notification::make()->title("Error Database")->danger()->body($e->getMessage())->send();
        }
    }

    private function updateFrontendMap($oLon, $oLat) {
        $this->dispatch('set-directions-inputs', 
            originLon: (float)$oLon, 
            originLat: (float)$oLat, 
            destinationLon: (float)($this->currentSuggestedDestination['longitude'] ?? null), 
            destinationLat: (float)($this->currentSuggestedDestination['latitude'] ?? null)
        );
    }
}