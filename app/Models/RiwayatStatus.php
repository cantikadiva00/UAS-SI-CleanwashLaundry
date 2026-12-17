<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiwayatStatus extends Model
{
    use HasFactory;

    protected $table = 'riwayat_status';

    protected $fillable = [
        'transaksi_laundry_id',
        'petugas_id',
        'status', // DITERIMA, DICUCI, DIKERINGKAN, DISETRIKA, SELESAI
        'waktu_ubah',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'waktu_ubah' => 'datetime',
        ];
    }

    public function transaksi()
    {
        return $this->belongsTo(TransaksiLaundry::class, 'transaksi_laundry_id');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
