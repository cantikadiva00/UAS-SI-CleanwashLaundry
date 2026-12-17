<?php

namespace App\Http\Controllers;

use App\Models\LaporanKompensasi;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pengantaran;
use App\Models\TransaksiLaundry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'total_transaksi' => TransaksiLaundry::count(),
            'transaksi_proses' => TransaksiLaundry::whereIn('status', ['DITERIMA', 'DICUCI', 'DIKERINGKAN', 'DISETRIKA'])->count(),
            'transaksi_selesai' => TransaksiLaundry::where('status', 'SELESAI')->count(),
            'total_pelanggan' => Pelanggan::count(),
            'piutang' => TransaksiLaundry::where('status_pembayaran', 'PIUTANG')->sum('sisa_bayar'),
            'pendapatan_hari_ini' => Pembayaran::whereDate('tanggal', today())->where('status', 'LUNAS')->sum('jumlah'),
            'kompensasi_menunggu' => LaporanKompensasi::where('status_persetujuan', 'MENUNGGU')->count(),
            'pengantaran_aktif' => Pengantaran::whereIn('status', ['MENUNGGU', 'DIAMBIL', 'DALAM_PERJALANAN'])->count(),
        ];

        $transaksiTerbaru = TransaksiLaundry::with(['pelanggan', 'petugas'])
            ->latest()
            ->take(6)
            ->get();

        $pengantaranHariIni = Pengantaran::with(['kurir', 'detailPengantaran.transaksi.pelanggan'])
            ->whereDate('tanggal_jadwal', today())
            ->take(5)
            ->get();

        return view('dashboard.index', compact('stats', 'transaksiTerbaru', 'pengantaranHariIni', 'user'));
    }
}
