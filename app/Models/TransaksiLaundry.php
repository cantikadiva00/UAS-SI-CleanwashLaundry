<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TransaksiLaundry extends Model
{
    use HasFactory;

    protected $table = 'transaksi_laundry';

    protected $fillable = [
        'nomor_nota',
        'pelanggan_id',
        'petugas_id',
        'voucher_id',
        'tanggal_terima',
        'status', // DITERIMA, DICUCI, DIKERINGKAN, DISETRIKA, SELESAI
        'total_harga_saat_transaksi',
        'diskon_voucher',
        'total',
        'uang_muka',
        'sisa_bayar',
        'status_pembayaran', // BELUM_LUNAS, LUNAS, PIUTANG
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_terima' => 'date',
            'total_harga_saat_transaksi' => 'decimal:2',
            'diskon_voucher' => 'decimal:2',
            'total' => 'decimal:2',
            'uang_muka' => 'decimal:2',
            'sisa_bayar' => 'decimal:2',
        ];
    }

    public function pelanggan()
    {
        return $this->belongsTo(Pelanggan::class, 'pelanggan_id');
    }

    public function petugas()
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function voucher()
    {
        return $this->belongsTo(Voucher::class, 'voucher_id');
    }

    public function detailPakaian()
    {
        return $this->hasMany(DetailPakaian::class, 'transaksi_laundry_id');
    }

    public function riwayatStatus()
    {
        return $this->hasMany(RiwayatStatus::class, 'transaksi_laundry_id')->orderBy('waktu_ubah', 'desc');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'transaksi_laundry_id')->orderBy('tanggal', 'desc');
    }

    public function laporanKompensasi()
    {
        return $this->hasMany(LaporanKompensasi::class, 'transaksi_laundry_id');
    }

    public function detailPengantaran()
    {
        return $this->hasMany(DetailPengantaran::class, 'transaksi_laundry_id');
    }

    /**
     * Hitung ulang total dan sisa bayar berdasarkan detail pakaian, voucher, dan pembayaran.
     */
    public function hitungUlang()
    {
        $subtotal = $this->detailPakaian()->sum('subtotal');
        $this->total_harga_saat_transaksi = $subtotal;

        $diskon = 0;
        if ($this->voucher) {
            $diskon = min($this->voucher->nilai, $subtotal);
        }
        $this->diskon_voucher = $diskon;
        $this->total = max(0, $subtotal - $diskon);

        $totalDibayar = $this->pembayaran()->where('status', 'LUNAS')->sum('jumlah');
        // Kompensasi yang disetujui juga dapat mengurangi tagihan jika dicatat
        $kompensasiDisetujui = $this->laporanKompensasi()->where('status_persetujuan', 'DISETUJUI')->sum('nilai_kompensasi');

        $sisa = max(0, $this->total - $totalDibayar - $kompensasiDisetujui);
        $this->sisa_bayar = $sisa;

        if ($sisa <= 0) {
            $this->status_pembayaran = 'LUNAS';
        } elseif ($this->pelanggan && $this->pelanggan->boleh_bayar_tempo) {
            $this->status_pembayaran = 'PIUTANG';
        } else {
            $this->status_pembayaran = 'BELUM_LUNAS';
        }

        $this->save();
    }
}
