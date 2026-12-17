<?php

namespace App\Http\Controllers;

use App\Models\DetailPakaian;
use App\Models\LaporanKompensasi;
use App\Models\RiwayatStatus;
use App\Models\TransaksiLaundry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProduksiController extends Controller
{
    /**
     * Papan Antrean & Pengerjaan Cucian (UC-03)
     */
    public function index(Request $request)
    {
        $statusFilter = $request->get('status', 'ALL');

        $query = TransaksiLaundry::with(['pelanggan', 'detailPakaian.jenisLayanan', 'riwayatStatus', 'laporanKompensasi'])
            ->whereIn('status', ['DITERIMA', 'DICUCI', 'DIKERINGKAN', 'DISETRIKA', 'SELESAI']);

        if ($statusFilter !== 'ALL') {
            $query->where('status', $statusFilter);
        }

        $transaksi = $query->orderBy('created_at', 'asc')->paginate(12);

        $counts = [
            'DITERIMA' => TransaksiLaundry::where('status', 'DITERIMA')->count(),
            'DICUCI' => TransaksiLaundry::where('status', 'DICUCI')->count(),
            'DIKERINGKAN' => TransaksiLaundry::where('status', 'DIKERINGKAN')->count(),
            'DISETRIKA' => TransaksiLaundry::where('status', 'DISETRIKA')->count(),
            'SELESAI' => TransaksiLaundry::where('status', 'SELESAI')->count(),
        ];

        return view('produksi.index', compact('transaksi', 'counts', 'statusFilter'));
    }

    /**
     * Update Status Tahapan Laundry
     */
    public function updateStatus(Request $request, $id)
    {
        $transaksi = TransaksiLaundry::with('detailPakaian.jenisLayanan')->findOrFail($id);

        $request->validate([
            'status_tujuan' => 'required|in:DICUCI,DIKERINGKAN,DISETRIKA,SELESAI',
            'catatan' => 'nullable|string',
        ]);

        $statusTujuan = $request->status_tujuan;

        // Cek aturan khusus: jika status_tujuan adalah DISETRIKA, tapi seluruh item layanan di transaksi ini tidak perlu setrika (misal cuci sepatu / kering lipat saja)
        $semuaTidakPerluSetrika = $transaksi->detailPakaian->every(function ($item) {
            return $item->jenisLayanan && !$item->jenisLayanan->perlu_setrika;
        });

        $catatanTambahan = $request->catatan;

        if ($statusTujuan === 'DISETRIKA' && $semuaTidakPerluSetrika) {
            // Sesuai aturan: Tahap yang tidak relevan dilewati langsung ke SELESAI
            $statusTujuan = 'SELESAI';
            $catatanTambahan = "Tahap setrika dilewati karena layanan tidak memerlukan penyetrikaan (otomatis langsung SELESAI). " . ($request->catatan ?? '');
        }

        $transaksi->update(['status' => $statusTujuan]);

        RiwayatStatus::create([
            'transaksi_laundry_id' => $transaksi->id,
            'petugas_id' => Auth::id(),
            'status' => $statusTujuan,
            'waktu_ubah' => now(),
            'catatan' => $catatanTambahan ?? "Tahap pengerjaan diperbarui menjadi {$statusTujuan} oleh " . Auth::user()->name,
        ]);

        return back()->with('success', "Status pengerjaan transaksi {$transaksi->nomor_nota} berhasil diubah menjadi: {$statusTujuan}");
    }

    /**
     * Simpan Laporan Kerusakan / Kehilangan (UC-03)
     */
    public function storeLaporan(Request $request, $id)
    {
        $transaksi = TransaksiLaundry::findOrFail($id);

        $request->validate([
            'detail_pakaian_id' => 'nullable|exists:detail_pakaian,id',
            'jenis' => 'required|in:RUSAK,HILANG',
            'deskripsi' => 'required|string',
            'nilai_kompensasi' => 'nullable|numeric|min:0',
        ]);

        LaporanKompensasi::create([
            'transaksi_laundry_id' => $transaksi->id,
            'detail_pakaian_id' => $request->detail_pakaian_id,
            'petugas_lapor_id' => Auth::id(),
            'jenis' => $request->jenis,
            'deskripsi' => $request->deskripsi,
            'nilai_kompensasi' => $request->nilai_kompensasi ?? 0,
            'status_persetujuan' => 'MENUNGGU',
            'tanggal_laporan' => now()->toDateString(),
        ]);

        RiwayatStatus::create([
            'transaksi_laundry_id' => $transaksi->id,
            'petugas_id' => Auth::id(),
            'status' => $transaksi->status,
            'waktu_ubah' => now(),
            'catatan' => "Petugas produksi melaporkan insiden pakaian {$request->jenis}: {$request->deskripsi}. Menunggu penetapan kompensasi dari Manajer.",
        ]);

        return back()->with('success', 'Laporan insiden berhasil dikirim. Menunggu peninjauan dan keputusan Manajer.');
    }
}
