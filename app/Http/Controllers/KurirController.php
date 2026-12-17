<?php

namespace App\Http\Controllers;

use App\Models\DetailPengantaran;
use App\Models\Pengantaran;
use App\Models\RiwayatStatus;
use App\Models\TransaksiLaundry;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KurirController extends Controller
{
    /**
     * Daftar Penugasan Pengantaran & Jemput (UC-05)
     */
    public function index()
    {
        $user = Auth::user();

        $query = Pengantaran::with(['kurir', 'detailPengantaran.transaksi.pelanggan'])->latest();

        // Jika login sebagai kurir, prioritaskan kurir yang bersangkutan
        if ($user->isKurir()) {
            $query->where('kurir_id', $user->id);
        }

        $pengantaran = $query->paginate(10);
        $kurirList = User::where('role', 'kurir')->where('is_active', true)->get();

        // Transaksi yang bisa dijadwalkan (belum ada pengantaran aktif atau SELESAI untuk antar, atau baru untuk jemput)
        $transaksiSiapAntar = TransaksiLaundry::with('pelanggan')
            ->where('status', 'SELESAI')
            ->whereDoesntHave('detailPengantaran', function ($q) {
                $q->where('jenis_tugas', 'ANTAR')->where('status_per_stop', 'SELESAI');
            })
            ->get();

        return view('kurir.index', compact('pengantaran', 'kurirList', 'transaksiSiapAntar'));
    }

    /**
     * Buat Penugasan Pengantaran Baru (Multi-transaksi)
     */
    public function store(Request $request)
    {
        $request->validate([
            'kurir_id' => 'required|exists:users,id',
            'tanggal_jadwal' => 'required|date',
            'transaksi_ids' => 'required|array|min:1',
            'transaksi_ids.*' => 'exists:transaksi_laundry,id',
            'jenis_tugas' => 'required|in:JEMPUT,ANTAR',
        ]);

        $pengantaran = Pengantaran::create([
            'kurir_id' => $request->kurir_id,
            'tanggal_jadwal' => $request->tanggal_jadwal,
            'status' => 'MENUNGGU',
        ]);

        $urutan = 1;
        foreach ($request->transaksi_ids as $trxId) {
            $trx = TransaksiLaundry::with('pelanggan')->findOrFail($trxId);
            DetailPengantaran::create([
                'pengantaran_id' => $pengantaran->id,
                'transaksi_laundry_id' => $trx->id,
                'jenis_tugas' => $request->jenis_tugas,
                'urutan_tujuan' => $urutan++,
                'status_per_stop' => 'MENUNGGU',
                'alamat_tujuan' => $trx->pelanggan->alamat,
                'catatan_stop' => 'Titik ke-' . ($urutan - 1),
            ]);
        }

        return back()->with('success', 'Rute penugasan kurir berhasil dijadwalkan dengan ' . count($request->transaksi_ids) . ' titik pengantaran.');
    }

    /**
     * Update Status Pengantaran Utama (MENUNGGU -> DIAMBIL -> DALAM_PERJALANAN -> DITERIMA / GAGAL)
     */
    public function updateStatus(Request $request, $id)
    {
        $pengantaran = Pengantaran::with('detailPengantaran.transaksi')->findOrFail($id);

        $request->validate([
            'status' => 'required|in:MENUNGGU,DIAMBIL,DALAM_PERJALANAN,DITERIMA,GAGAL',
            'catatan_gagal' => 'nullable|string',
            'tanggal_jadwal_ulang' => 'nullable|date',
        ]);

        $pengantaran->status = $request->status;

        if ($request->status === 'GAGAL') {
            $pengantaran->catatan_gagal = $request->catatan_gagal ?? 'Pelanggan tidak berada di lokasi/tidak dapat dihubungi';
            if ($request->filled('tanggal_jadwal_ulang')) {
                $pengantaran->tanggal_jadwal_ulang = $request->tanggal_jadwal_ulang;
            }

            // Update setiap stop menjadi GAGAL
            foreach ($pengantaran->detailPengantaran as $stop) {
                $stop->update(['status_per_stop' => 'GAGAL']);
                RiwayatStatus::create([
                    'transaksi_laundry_id' => $stop->transaksi_laundry_id,
                    'petugas_id' => Auth::id(),
                    'status' => $stop->transaksi->status,
                    'waktu_ubah' => now(),
                    'catatan' => "Pengantaran GAGAL oleh Kurir. Keterangan: " . $pengantaran->catatan_gagal . ($pengantaran->tanggal_jadwal_ulang ? " (Dijadwalkan ulang pada: {$pengantaran->tanggal_jadwal_ulang})" : ""),
                ]);
            }
        } elseif ($request->status === 'DITERIMA') {
            // Berhasil diterima oleh pelanggan
            foreach ($pengantaran->detailPengantaran as $stop) {
                $stop->update(['status_per_stop' => 'SELESAI']);
                RiwayatStatus::create([
                    'transaksi_laundry_id' => $stop->transaksi_laundry_id,
                    'petugas_id' => Auth::id(),
                    'status' => $stop->transaksi->status,
                    'waktu_ubah' => now(),
                    'catatan' => "Paket pakaian telah berhasil diantarkan/diterima oleh pelanggan melalui Kurir " . Auth::user()->name,
                ]);
            }
        } else {
            // Status DIAMBIL atau DALAM_PERJALANAN
            foreach ($pengantaran->detailPengantaran as $stop) {
                RiwayatStatus::create([
                    'transaksi_laundry_id' => $stop->transaksi_laundry_id,
                    'petugas_id' => Auth::id(),
                    'status' => $stop->transaksi->status,
                    'waktu_ubah' => now(),
                    'catatan' => "Status pengantaran: {$request->status} dibawa oleh Kurir " . Auth::user()->name,
                ]);
            }
        }

        $pengantaran->save();

        return back()->with('success', "Status pengantaran berhasil diperbarui menjadi: {$request->status}");
    }

    /**
     * Update Status per Stop Titik Antar
     */
    public function updateStop(Request $request, $stopId)
    {
        $stop = DetailPengantaran::with('transaksi')->findOrFail($stopId);

        $request->validate([
            'status_per_stop' => 'required|in:MENUNGGU,SELESAI,GAGAL',
            'catatan_stop' => 'nullable|string',
        ]);

        $stop->status_per_stop = $request->status_per_stop;
        if ($request->filled('catatan_stop')) {
            $stop->catatan_stop = $request->catatan_stop;
        }
        $stop->save();

        RiwayatStatus::create([
            'transaksi_laundry_id' => $stop->transaksi_laundry_id,
            'petugas_id' => Auth::id(),
            'status' => $stop->transaksi->status,
            'waktu_ubah' => now(),
            'catatan' => "Titik pengantaran ({$stop->jenis_tugas}) diperbarui menjadi {$request->status_per_stop}. " . ($request->catatan_stop ?? ''),
        ]);

        return back()->with('success', "Titik stop {$stop->urutan_tujuan} berhasil diperbarui.");
    }
}
