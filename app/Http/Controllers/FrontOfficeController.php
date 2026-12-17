<?php

namespace App\Http\Controllers;

use App\Models\DetailPakaian;
use App\Models\JenisLayanan;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\RiwayatStatus;
use App\Models\TarifLayanan;
use App\Models\TransaksiLaundry;
use App\Models\Voucher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class FrontOfficeController extends Controller
{
    /**
     * Daftar Transaksi Front Office
     */
    public function index(Request $request)
    {
        $query = TransaksiLaundry::with(['pelanggan', 'petugas', 'detailPakaian.jenisLayanan'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nomor_nota', 'like', "%{$search}%")
                  ->orWhereHas('pelanggan', function ($qp) use ($search) {
                      $qp->where('nama', 'like', "%{$search}%")
                         ->orWhere('no_telp', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('status_pembayaran')) {
            $query->where('status_pembayaran', $request->status_pembayaran);
        }

        $transaksi = $query->paginate(10)->withQueryString();

        return view('fo.transaksi.index', compact('transaksi'));
    }

    /**
     * Form Transaksi Baru (UC-01 & UC-02)
     */
    public function create()
    {
        $pelanggan = Pelanggan::orderBy('nama')->get();
        $layanan = JenisLayanan::with(['tarif' => function ($q) {
            $q->whereNull('berlaku_sampai')->orWhere('berlaku_sampai', '>=', now()->toDateString());
        }])->get();

        return view('fo.transaksi.create', compact('pelanggan', 'layanan'));
    }

    /**
     * Simpan Transaksi Baru (UC-01 & UC-02)
     */
    public function store(Request $request)
    {
        $request->validate([
            'pelanggan_id' => 'required|exists:pelanggan,id',
            'items' => 'required|array|min:1',
            'items.*.jenis_layanan_id' => 'required|exists:jenis_layanan,id',
            'items.*.tarif_layanan_id' => 'required|exists:tarif_layanan,id',
            'items.*.nama_item' => 'required|string',
            'uang_muka' => 'nullable|numeric|min:0',
            'voucher_kode' => 'nullable|string',
            'catatan' => 'nullable|string',
        ]);

        return DB::transaction(function () use ($request) {
            // 1. Generate nomor nota unik: CW-YYYYMM-XXXX
            $prefix = 'CW-' . date('Ym') . '-';
            $lastTrx = TransaksiLaundry::where('nomor_nota', 'like', "{$prefix}%")
                ->orderBy('id', 'desc')
                ->first();

            $nextNumber = 1;
            if ($lastTrx) {
                $lastNumber = (int) substr($lastTrx->nomor_nota, -4);
                $nextNumber = $lastNumber + 1;
            }
            $nomorNota = $prefix . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

            $pelanggan = Pelanggan::findOrFail($request->pelanggan_id);

            // 2. Hitung total bruto item pakaian
            $totalBruto = 0;
            $itemsData = [];

            foreach ($request->items as $item) {
                $layanan = JenisLayanan::findOrFail($item['jenis_layanan_id']);
                $tarif = TarifLayanan::findOrFail($item['tarif_layanan_id']);

                $subtotal = 0;
                $berat = null;
                $jumlah = null;

                if ($layanan->metode_hitung === 'BERAT') {
                    $berat = floatval($item['berat_kg'] ?? 1);
                    $subtotal = round($berat * $tarif->harga_per_satuan, 2);
                } else {
                    $jumlah = intval($item['jumlah'] ?? 1);
                    $subtotal = round($jumlah * $tarif->harga_per_satuan, 2);
                }

                $totalBruto += $subtotal;

                $itemsData[] = [
                    'jenis_layanan_id' => $layanan->id,
                    'tarif_layanan_id' => $tarif->id,
                    'nama_item' => $item['nama_item'],
                    'berat_kg' => $berat,
                    'jumlah' => $jumlah,
                    'catatan_khusus' => $item['catatan_khusus'] ?? null,
                    'harga_satuan_snapshot' => $tarif->harga_per_satuan, // Snapshot tarif
                    'subtotal' => $subtotal,
                ];
            }

            // 3. Validasi & Penggunaan Voucher (UC-02)
            $voucher = null;
            $diskonVoucher = 0;
            if ($request->filled('voucher_kode')) {
                $kode = trim($request->voucher_kode);
                $v = Voucher::where('nomor_voucher', $kode)->first();

                if (!$v) {
                    return back()->withInput()->with('error', "Voucher '{$kode}' tidak ditemukan.");
                }

                if (!$v->isValid()) {
                    return back()->withInput()->with('error', "Voucher '{$kode}' sudah kedaluwarsa atau telah digunakan.");
                }

                $voucher = $v;
                $diskonVoucher = min($v->nilai, $totalBruto);
            }

            $totalNetto = max(0, $totalBruto - $diskonVoucher);
            $uangMuka = floatval($request->uang_muka ?? 0);

            if ($uangMuka > $totalNetto) {
                $uangMuka = $totalNetto;
            }

            $sisaBayar = max(0, $totalNetto - $uangMuka);

            $statusPembayaran = 'BELUM_LUNAS';
            if ($sisaBayar == 0) {
                $statusPembayaran = 'LUNAS';
            } elseif ($pelanggan->boleh_bayar_tempo) {
                $statusPembayaran = 'PIUTANG';
            }

            // 4. Simpan Transaksi Laundry
            $transaksi = TransaksiLaundry::create([
                'nomor_nota' => $nomorNota,
                'pelanggan_id' => $pelanggan->id,
                'petugas_id' => Auth::id(),
                'voucher_id' => $voucher ? $voucher->id : null,
                'tanggal_terima' => now()->toDateString(),
                'status' => 'DITERIMA',
                'total_harga_saat_transaksi' => $totalBruto,
                'diskon_voucher' => $diskonVoucher,
                'total' => $totalNetto,
                'uang_muka' => $uangMuka,
                'sisa_bayar' => $sisaBayar,
                'status_pembayaran' => $statusPembayaran,
                'catatan' => $request->catatan,
            ]);

            // Tandai voucher terpakai
            if ($voucher) {
                $voucher->update(['status' => 'TERPAKAI']);
            }

            // 5. Simpan Detail Pakaian
            foreach ($itemsData as $item) {
                $item['transaksi_laundry_id'] = $transaksi->id;
                DetailPakaian::create($item);
            }

            // 6. Catat Riwayat Status DITERIMA
            RiwayatStatus::create([
                'transaksi_laundry_id' => $transaksi->id,
                'petugas_id' => Auth::id(),
                'status' => 'DITERIMA',
                'waktu_ubah' => now(),
                'catatan' => 'Pakaian diterima di loket Front Office oleh ' . Auth::user()->name,
            ]);

            // 7. Jika ada Uang Muka, catat di tabel pembayaran
            if ($uangMuka > 0) {
                Pembayaran::create([
                    'transaksi_laundry_id' => $transaksi->id,
                    'petugas_id' => Auth::id(),
                    'tanggal' => now(),
                    'jenis' => 'UANG_MUKA',
                    'jumlah' => $uangMuka,
                    'metode' => $request->metode_pembayaran ?? 'TUNAI',
                    'status' => 'LUNAS',
                    'catatan' => 'Uang muka pendaftaran transaksi ' . $nomorNota,
                ]);
            }

            return redirect()->route('fo.transaksi.show', $transaksi->id)
                ->with('success', "Transaksi baru berhasil disimpan dengan Nomor Nota: {$nomorNota}");
        });
    }

    /**
     * Detail Transaksi & Cetak Nota
     */
    public function show($id)
    {
        $transaksi = TransaksiLaundry::with([
            'pelanggan',
            'petugas',
            'voucher',
            'detailPakaian.jenisLayanan',
            'detailPakaian.tarifLayanan',
            'riwayatStatus.petugas',
            'pembayaran.petugas',
            'laporanKompensasi.pelapor',
            'laporanKompensasi.manajer',
            'detailPengantaran.pengantaran.kurir',
        ])->findOrFail($id);

        return view('fo.transaksi.show', compact('transaksi'));
    }

    /**
     * Timbang Ulang Berat (Skenario Khusus Alt-3 & Alt-4)
     */
    public function timbangUlang(Request $request, $id)
    {
        $transaksi = TransaksiLaundry::with('detailPakaian')->findOrFail($id);

        $request->validate([
            'detail_id' => 'required|exists:detail_pakaian,id',
            'berat_baru' => 'required|numeric|min:0.1',
            'alasan' => 'nullable|string',
        ]);

        $detail = DetailPakaian::where('transaksi_laundry_id', $transaksi->id)
            ->findOrFail($request->detail_id);

        $beratLama = $detail->berat_kg;
        $beratBaru = floatval($request->berat_baru);
        $subtotalBaru = round($beratBaru * $detail->harga_satuan_snapshot, 2);

        $detail->update([
            'berat_kg' => $beratBaru,
            'subtotal' => $subtotalBaru,
        ]);

        // Hitung ulang transaksi
        $transaksi->hitungUlang();

        // Catat riwayat perubahan berat
        RiwayatStatus::create([
            'transaksi_laundry_id' => $transaksi->id,
            'petugas_id' => Auth::id(),
            'status' => $transaksi->status,
            'waktu_ubah' => now(),
            'catatan' => "Timbang ulang item '{$detail->nama_item}': berat disesuaikan dari {$beratLama} kg menjadi {$beratBaru} kg. " . ($request->alasan ? "Alasan: " . $request->alasan : ""),
        ]);

        return back()->with('success', "Item '{$detail->nama_item}' berhasil ditimbang ulang. Total tagihan otomatis dihitung kembali.");
    }

    /**
     * Pengambilan Pakaian & Pelunasan Tagihan (UC-04)
     */
    public function prosesPengambilan(Request $request, $id)
    {
        $transaksi = TransaksiLaundry::with(['pelanggan', 'pembayaran', 'laporanKompensasi'])->findOrFail($id);

        // 1. Cek status laundry (harus SELESAI sesuai UC-04)
        if ($transaksi->status !== 'SELESAI') {
            return back()->with('error', "Pakaian belum dapat diserahkan karena status cucian saat ini masih [{$transaksi->status}]. Status harus SELESAI.");
        }

        // 2. Cek saldo sisa tagihan
        if ($transaksi->sisa_bayar > 0) {
            // Jika ada pembayaran yang dikirimkan
            if ($request->has('bayar_pelunasan') && $request->filled('nominal_bayar')) {
                $nominal = floatval($request->nominal_bayar);
                if ($nominal <= 0) {
                    return back()->with('error', "Nominal pembayaran tidak valid.");
                }

                $nominalDibayar = min($nominal, $transaksi->sisa_bayar);

                Pembayaran::create([
                    'transaksi_laundry_id' => $transaksi->id,
                    'petugas_id' => Auth::id(),
                    'tanggal' => now(),
                    'jenis' => 'PELUNASAN',
                    'jumlah' => $nominalDibayar,
                    'metode' => $request->metode_pembayaran ?? 'TUNAI',
                    'status' => 'LUNAS',
                    'catatan' => 'Pelunasan tagihan saat pengambilan pakaian',
                ]);

                $transaksi->hitungUlang();

                if ($transaksi->sisa_bayar <= 0) {
                    $transaksi->update(['status_pembayaran' => 'LUNAS']);
                }
            }

            // Periksa kembali setelah pembayaran: jika masih ada sisa saldo
            if ($transaksi->sisa_bayar > 0) {
                // Skenario Khusus Dokumen: Cek hak bayar tempo
                if ($transaksi->pelanggan->boleh_bayar_tempo) {
                    // Diizinkan serah terima sebagai piutang
                    $transaksi->update(['status_pembayaran' => 'PIUTANG']);
                    RiwayatStatus::create([
                        'transaksi_laundry_id' => $transaksi->id,
                        'petugas_id' => Auth::id(),
                        'status' => 'SELESAI',
                        'waktu_ubah' => now(),
                        'catatan' => "Serah terima pakaian disetujui dengan status PIUTANG (Pelanggan memiliki hak pembayaran tempo). Sisa tagihan: Rp " . number_format($transaksi->sisa_bayar, 0, ',', '.'),
                    ]);

                    return back()->with('success', "Pakaian berhasil diserahkan kepada pelanggan. Sisa tagihan sebesar Rp " . number_format($transaksi->sisa_bayar, 0, ',', '.') . " dicatat sebagai piutang berizin.");
                } else {
                    // Ditolak sesuai aturan: Sistem menahan serah terima jika masih ada saldo tanpa hak bayar tempo
                    return back()->with('error', "PERHATIAN: Sistem menahan penyerahan pakaian karena masih ada sisa tagihan Rp " . number_format($transaksi->sisa_bayar, 0, ',', '.') . " dan pelanggan tidak memiliki hak bayar tempo yang disetujui.");
                }
            }
        }

        // Jika sudah lunas
        RiwayatStatus::create([
            'transaksi_laundry_id' => $transaksi->id,
            'petugas_id' => Auth::id(),
            'status' => 'SELESAI',
            'waktu_ubah' => now(),
            'catatan' => 'Pakaian telah diserahkan lunas kepada pelanggan oleh ' . Auth::user()->name,
        ]);

        return back()->with('success', 'Pakaian berhasil diserahkan dan transaksi dinyatakan LUNAS sempurna!');
    }

    /**
     * Master Data Pelanggan
     */
    public function pelanggan(Request $request)
    {
        $query = Pelanggan::withCount('transaksi')->orderBy('nama');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where('nama', 'like', "%{$s}%")->orWhere('no_telp', 'like', "%{$s}%");
        }

        $pelanggan = $query->paginate(10);
        return view('fo.pelanggan.index', compact('pelanggan'));
    }

    public function storePelanggan(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'no_telp' => 'required|string|max:50',
            'alamat' => 'required|string',
            'boleh_bayar_tempo' => 'nullable|boolean',
        ]);

        Pelanggan::create([
            'nama' => $request->nama,
            'no_telp' => $request->no_telp,
            'alamat' => $request->alamat,
            'boleh_bayar_tempo' => $request->has('boleh_bayar_tempo'),
        ]);

        return back()->with('success', 'Data pelanggan baru berhasil ditambahkan.');
    }

    public function toggleTempoPelanggan($id)
    {
        $pelanggan = Pelanggan::findOrFail($id);
        $pelanggan->boleh_bayar_tempo = !$pelanggan->boleh_bayar_tempo;
        $pelanggan->save();

        $status = $pelanggan->boleh_bayar_tempo ? 'Diberikan Hak Bayar Tempo' : 'Hak Bayar Tempo Dicabut';
        return back()->with('success', "Status pelanggan '{$pelanggan->nama}' diperbarui: {$status}");
    }
}
