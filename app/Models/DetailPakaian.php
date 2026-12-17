<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DetailPakaian extends Model
{
    use HasFactory;

    protected $table = 'detail_pakaian';

    protected $fillable = [
        'transaksi_laundry_id',
        'jenis_layanan_id',
        'tarif_layanan_id',
        'nama_item',
        'berat_kg',
        'jumlah',
        'catatan_khusus',
        'harga_satuan_snapshot',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'berat_kg' => 'decimal:2',
            'harga_satuan_snapshot' => 'decimal:2',
            'subtotal' => 'decimal:2',
        ];
    }

    public function transaksi()
    {
        return $this->belongsTo(TransaksiLaundry::class, 'transaksi_laundry_id');
    }

    public function jenisLayanan()
    {
        return $this->belongsTo(JenisLayanan::class, 'jenis_layanan_id');
    }

    public function tarifLayanan()
    {
        return $this->belongsTo(TarifLayanan::class, 'tarif_layanan_id');
    }

    public function laporanKompensasi()
    {
        return $this->hasMany(LaporanKompensasi::class, 'detail_pakaian_id');
    }
}
