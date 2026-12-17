<?php

namespace App\Http\Controllers;

use App\Models\DetailPakaian;
use App\Models\JenisLayanan;
use App\Models\LaporanKompensasi;
use App\Models\Pembayaran;
use App\Models\RiwayatStatus;
use App\Models\TarifLayanan;
use App\Models\TransaksiLaundry;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    /**
     * Master Data Jenis Layanan & Tarif
     */
    public function layanan()
    {
        $layanan = JenisLayanan::with('tarif')->get();
        return view('admin.layanan.index', compact('layanan'));
    }

    public function storeLayanan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'metode_hitung' => 'required|in:BERAT,JUMLAH',
            'perlu_setrika' => 'nullable|boolean',
        ]);

        $tahapan = ['DICUCI', 'DIKERINGKAN'];
        if ($request->has('perlu_setrika')) {
            $tahapan[] = 'DISETRIKA';
        }
        $tahapan[] = 'SELESAI';

        JenisLayanan::create([
            'nama' => $request->nama,
            'metode_hitung' => $request->metode_hitung,
            'perlu_setrika' => $request->has('perlu_setrika'),
            'daftar_tahap_proses' => $tahapan,
        ]);

        return back()->with('success', "Jenis layanan '{$request->nama}' berhasil ditambahkan.");
    }

    public function storeTarif(Request $request)
    {
        $request->validate([
            'jenis_layanan_id' => 'required|exists:jenis_layanan,id',
            'tingkat_kecepatan' => 'required|in:REGULER,EXPRESS,KILAT',
            'harga_per_satuan' => 'required|numeric|min:0',
            'berlaku_mulai' => 'required|date',
            'berlaku_sampai' => 'nullable|date|after_or_equal:berlaku_mulai',
        ]);

        TarifLayanan::create($request->all());

        return back()->with('success', 'Tarif layanan baru berhasil disimpan.');
    }

    /**
     * Master Data Voucher
     */
    public function voucher()
    {
        // Update voucher yang melewati masa berlaku jadi KEDALUWARSA
        Voucher::where('status', 'TERSEDIA')
            ->where('berlaku_sampai', '<', now()->toDateString())
            ->update(['status' => 'KEDALUWARSA']);

        $vouchers = Voucher::with('transaksi')->latest()->paginate(10);
        return view('admin.voucher.index', compact('vouchers'));
    }

    public function storeVoucher(Request $request)
    {
        $request->validate([
            'nomor_voucher' => 'required|string|unique:voucher,nomor_voucher',
            'nilai' => 'required|numeric|min:1000',
            'berlaku_sampai' => 'required|date|after_or_equal:today',
        ]);

        Voucher::create([
            'nomor_voucher' => strtoupper(trim($request->nomor_voucher)),
            'nilai' => $request->nilai,
            'berlaku_sampai' => $request->berlaku_sampai,
            'status' => 'TERSEDIA',
        ]);

        return back()->with('success', "Voucher '{$request->nomor_voucher}' berhasil dibuat.");
    }

    /**
     * Peninjauan & Persetujuan Laporan Kompensasi Kerusakan / Kehilangan
     */
    public function kompensasi()
    {
        $laporan = LaporanKompensasi::with(['transaksi.pelanggan', 'detailPakaian', 'pelapor', 'manajer'])
            ->latest()
            ->paginate(10);

        return view('admin.kompensasi.index', compact('laporan'));
    }

    public function approveKompensasi(Request $request, $id)
    {
        $laporan = LaporanKompensasi::with('transaksi')->findOrFail($id);

        $request->validate([
            'status_persetujuan' => 'required|in:DISETUJUI,DITOLAK',
            'nilai_kompensasi' => 'required|numeric|min:0',
            'catatan_manajer' => 'nullable|string',
        ]);

        $laporan->update([
            'status_persetujuan' => $request->status_persetujuan,
            'nilai_kompensasi' => $request->nilai_kompensasi,
            'disetujui_oleh_id' => Auth::id(),
            'catatan_manajer' => $request->catatan_manajer,
        ]);

        // Jika disetujui, hitung ulang tagihan transaksi (kompensasi memotong sisa bayar pelanggan)
        if ($request->status_persetujuan === 'DISETUJUI') {
            $laporan->transaksi->hitungUlang();
        }

        RiwayatStatus::create([
            'transaksi_laundry_id' => $laporan->transaksi_laundry_id,
            'petugas_id' => Auth::id(),
            'status' => $laporan->transaksi->status,
            'waktu_ubah' => now(),
            'catatan' => "Manajer " . Auth::user()->name . " memproses laporan insiden [{$laporan->jenis}]: {$request->status_persetujuan}. Nilai Kompensasi: Rp " . number_format($request->nilai_kompensasi, 0, ',', '.') . ". " . ($request->catatan_manajer ?? ''),
        ]);

        return back()->with('success', "Keputusan laporan kompensasi berhasil disimpan: {$request->status_persetujuan}");
    }

    /**
     * Manajemen Petugas & Peran
     */
    public function petugas()
    {
        $petugas = User::latest()->paginate(10);
        return view('admin.petugas.index', compact('petugas'));
    }

    public function storePetugas(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'role' => 'required|in:admin,fo,produksi,kurir',
            'no_telp' => 'nullable|string',
            'password' => 'required|string|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'no_telp' => $request->no_telp,
            'password' => Hash::make($request->password),
            'is_active' => true,
        ]);

        return back()->with('success', "Petugas baru '{$request->name}' berhasil didaftarkan.");
    }

    /**
     * Laporan Terpadu CleanWash
     */
    public function laporan(Request $request)
    {
        $startDate = $request->get('start_date', now()->startOfMonth()->toDateString());
        $endDate = $request->get('end_date', now()->toDateString());

        $transaksi = TransaksiLaundry::with(['pelanggan', 'petugas', 'pembayaran'])
            ->whereBetween('tanggal_terima', [$startDate, $endDate])
            ->latest()
            ->get();

        $totalPendapatan = Pembayaran::where('status', 'LUNAS')
            ->whereBetween('tanggal', [$startDate . ' 00:00:00', $endDate . ' 23:59:59'])
            ->sum('jumlah');

        $totalPiutang = TransaksiLaundry::where('status_pembayaran', 'PIUTANG')->sum('sisa_bayar');
        $totalKompensasi = LaporanKompensasi::where('status_persetujuan', 'DISETUJUI')->sum('nilai_kompensasi');

        return view('admin.laporan.index', compact('transaksi', 'totalPendapatan', 'totalPiutang', 'totalKompensasi', 'startDate', 'endDate'));
    }
}
