<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pembayaran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran';

    protected $fillable = [
        'transaksi_laundry_id',
        'petugas_id',
        'tanggal',
        'jenis', // UANG_MUKA, PELUNASAN
        'jumlah',
        'metode', // TUNAI, QRIS, TRANSFER
        'status', // LUNAS, PENDING, PIUTANG
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal' => 'datetime',
            'jumlah' => 'decimal:2',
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
