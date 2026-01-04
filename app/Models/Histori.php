<?php

// app/Models/Histori.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Histori extends Model
{
    use HasFactory;

    protected $primaryKey = 'id';

    protected $fillable = [
        'id_sampah',
        'user_id',
        'tgl_pengangkutan',
        'created_at',
    ];

    // Relasi: Satu histori merujuk ke satu data sampah
    public function sampah(): BelongsTo
    {
        return $this->belongsTo(Sampah::class, 'id_sampah');
    }

    // Relasi: Satu histori dicatat oleh satu user (admin/petugas)
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    protected $casts = [
        'tgl_pengangkutan' => 'datetime',
    ];
}
