<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo; // <-- TAMBAHKAN INI
use App\Models\Lokasi; // <-- TAMBAHKAN INI

class Warga extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_warga';
    
    protected $fillable = [
        'kode_warga',
        'nama_warga',
        'alamat',
        'rw',
        'latitude',
        'longitude',
        'no_hp',
        'gambar',

    ];

    // Relasi: Satu warga bisa memiliki banyak data sampah
    public function sampah(): HasMany
    {
        return $this->hasMany(Sampah::class, 'id_warga');
    }

    public function lokasi(): BelongsTo
    {
        // foreignKey di tabel 'wargas' adalah 'id_lokasi'
        // ownerKey (primary key) di tabel 'lokasi' adalah 'id_lokasi'
        return $this->belongsTo(Lokasi::class, 'id_lokasi', 'id_lokasi');
    }

    public function getLatitudeAttribute($value)
    {
        // Mengganti koma (,) dengan titik (.) jika ada
        return str_replace(',', '.', $value);
    }

    /**
     * Accessor untuk memastikan longitude selalu menggunakan titik desimal.
     */
    public function getLongitudeAttribute($value)
    {
        // Mengganti koma (,) dengan titik (.) jika ada
        return str_replace(',', '.', $value);
    }
}
