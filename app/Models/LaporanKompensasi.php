<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LaporanKompensasi extends Model
{
    use HasFactory;

    protected $table = 'laporan_kompensasi';

    protected $fillable = [
        'transaksi_laundry_id',
        'detail_pakaian_id',
        'petugas_lapor_id',
        'disetujui_oleh_id',
        'jenis', // RUSAK, HILANG
        'deskripsi',
        'nilai_kompensasi',
        'status_persetujuan', // MENUNGGU, DISETUJUI, DITOLAK
        'tanggal_laporan',
        'catatan_manajer',
    ];

    protected function casts(): array
    {
        return [
            'nilai_kompensasi' => 'decimal:2',
            'tanggal_laporan' => 'date',
        ];
    }

    public function transaksi()
    {
        return $this->belongsTo(TransaksiLaundry::class, 'transaksi_laundry_id');
    }

    public function detailPakaian()
    {
        return $this->belongsTo(DetailPakaian::class, 'detail_pakaian_id');
    }

    public function pelapor()
    {
        return $this->belongsTo(User::class, 'petugas_lapor_id');
    }

    public function manajer()
    {
        return $this->belongsTo(User::class, 'disetujui_oleh_id');
    }
}
