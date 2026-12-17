<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPengantaran extends Model
{
    use HasFactory;

    protected $table = 'detail_pengantaran';

    protected $fillable = [
        'pengantaran_id',
        'transaksi_laundry_id',
        'jenis_tugas', // JEMPUT, ANTAR
        'urutan_tujuan',
        'status_per_stop', // MENUNGGU, SELESAI, GAGAL
        'alamat_tujuan',
        'catatan_stop',
    ];

    public function pengantaran()
    {
        return $this->belongsTo(Pengantaran::class, 'pengantaran_id');
    }

    public function transaksi()
    {
        return $this->belongsTo(TransaksiLaundry::class, 'transaksi_laundry_id');
    }
}
