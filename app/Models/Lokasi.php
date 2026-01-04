<?php

// app/Models/Lokasi.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lokasi extends Model
{
    use HasFactory;

    protected $primaryKey = 'id_lokasi';

    protected $fillable = [
        'nama_lokasi',
        'latitude',
        'longitude',
    ];

    // Definisikan relasi: Satu Lokasi bisa dimiliki oleh banyak Warga (jika 1 rumah banyak warga)
    // atau bisa juga one-to-one tergantung aturan bisnis. Kita asumsikan one-to-many.
    public function warga(): HasMany
    {
        return $this->hasMany(Warga::class, 'id_lokasi');
    }

    // Relasi: Satu Lokasi bisa memiliki banyak data sampah
    public function sampah(): HasMany
    {
        return $this->hasMany(Sampah::class, 'id_lokasi');
    }
}