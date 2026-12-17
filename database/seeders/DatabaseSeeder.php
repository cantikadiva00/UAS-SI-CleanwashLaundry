<?php

namespace Database\Seeders;

use App\Models\DetailPakaian;
use App\Models\DetailPengantaran;
use App\Models\JenisLayanan;
use App\Models\LaporanKompensasi;
use App\Models\Pelanggan;
use App\Models\Pembayaran;
use App\Models\Pengantaran;
use App\Models\RiwayatStatus;
use App\Models\TarifLayanan;
use App\Models\TransaksiLaundry;
use App\Models\User;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Petugas (Users) sesuai Aktor Dokumen
        $admin = User::firstOrCreate(['email' => 'admin@cleanwash.com'], [
            'name' => 'Diva Cantika (Admin/Manajer)',
            'role' => 'admin',
            'no_telp' => '081234567800',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $fo = User::firstOrCreate(['email' => 'fo@cleanwash.com'], [
            'name' => 'Azizah Rahma (Petugas Front Office)',
            'role' => 'fo',
            'no_telp' => '081234567801',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $produksi = User::firstOrCreate(['email' => 'produksi@cleanwash.com'], [
            'name' => 'Prasetya (Petugas Produksi)',
            'role' => 'produksi',
            'no_telp' => '081234567802',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        $kurir = User::firstOrCreate(['email' => 'kurir@cleanwash.com'], [
            'name' => 'Jonathan (Kurir CleanWash)',
            'role' => 'kurir',
            'no_telp' => '081234567803',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);

        // 2. Pelanggan
        $pelanggan1 = Pelanggan::create([
            'nama' => 'Anisa Pertiwi',
            'no_telp' => '081298765432',
            'alamat' => 'Jl. Hayam Wuruk No. 18, Kec. Kota, Kediri',
            'boleh_bayar_tempo' => false,
        ]);

        $pelanggan2 = Pelanggan::create([
            'nama' => 'Hotel Grand Surya Kediri (Mitra)',
            'no_telp' => '085678901234',
            'alamat' => 'Jl. Dhoho No. 95, Kediri',
            'boleh_bayar_tempo' => true, // Hak bayar tempo disetujui
        ]);

        $pelanggan3 = Pelanggan::create([
            'nama' => 'Rian Hidayat (Mahasiswa)',
            'no_telp' => '087812349988',
            'alamat' => 'Jl. Veteran No. 12B, Mojoroto, Kediri',
            'boleh_bayar_tempo' => false,
        ]);

        // 3. Jenis Layanan & Tarif
        $layananKomplit = JenisLayanan::create([
            'nama' => 'Cuci Komplit (Cuci, Kering, Setrika)',
            'metode_hitung' => 'BERAT',
            'perlu_setrika' => true,
            'daftar_tahap_proses' => ['DICUCI', 'DIKERINGKAN', 'DISETRIKA', 'SELESAI'],
        ]);

        $tarifKomplitReguler = TarifLayanan::create([
            'jenis_layanan_id' => $layananKomplit->id,
            'tingkat_kecepatan' => 'REGULER',
            'harga_per_satuan' => 7000,
            'berlaku_mulai' => '2026-01-01',
        ]);

        $tarifKomplitExpress = TarifLayanan::create([
            'jenis_layanan_id' => $layananKomplit->id,
            'tingkat_kecepatan' => 'EXPRESS',
            'harga_per_satuan' => 11000,
            'berlaku_mulai' => '2026-01-01',
        ]);

        $layananKering = JenisLayanan::create([
            'nama' => 'Cuci Kering Lipat',
            'metode_hitung' => 'BERAT',
            'perlu_setrika' => false,
            'daftar_tahap_proses' => ['DICUCI', 'DIKERINGKAN', 'SELESAI'],
        ]);

        $tarifKeringReguler = TarifLayanan::create([
            'jenis_layanan_id' => $layananKering->id,
            'tingkat_kecepatan' => 'REGULER',
            'harga_per_satuan' => 5000,
            'berlaku_mulai' => '2026-01-01',
        ]);

        $layananSepatu = JenisLayanan::create([
            'nama' => 'Cuci Sepatu Spesial',
            'metode_hitung' => 'JUMLAH',
            'perlu_setrika' => false, // Setrika dilewati
            'daftar_tahap_proses' => ['DICUCI', 'DIKERINGKAN', 'SELESAI'],
        ]);

        $tarifSepatuReguler = TarifLayanan::create([
            'jenis_layanan_id' => $layananSepatu->id,
            'tingkat_kecepatan' => 'REGULER',
            'harga_per_satuan' => 25000,
            'berlaku_mulai' => '2026-01-01',
        ]);

        $layananBedcover = JenisLayanan::create([
            'nama' => 'Cuci Bedcover / Selimut Jumbo',
            'metode_hitung' => 'JUMLAH',
            'perlu_setrika' => true,
            'daftar_tahap_proses' => ['DICUCI', 'DIKERINGKAN', 'DISETRIKA', 'SELESAI'],
        ]);

        $tarifBedcoverReguler = TarifLayanan::create([
            'jenis_layanan_id' => $layananBedcover->id,
            'tingkat_kecepatan' => 'REGULER',
            'harga_per_satuan' => 22000,
            'berlaku_mulai' => '2026-01-01',
        ]);

        // 4. Voucher
        $voucher1 = Voucher::create([
            'nomor_voucher' => 'DISKON10K',
            'nilai' => 10000,
            'berlaku_sampai' => now()->addMonths(2)->toDateString(),
            'status' => 'TERSEDIA',
        ]);

        $voucher2 = Voucher::create([
            'nomor_voucher' => 'CLEANWASH20',
            'nilai' => 20000,
            'berlaku_sampai' => now()->addMonths(1)->toDateString(),
            'status' => 'TERSEDIA',
        ]);

        $voucherExpired = Voucher::create([
            'nomor_voucher' => 'KEDALUWARSA5K',
            'nilai' => 5000,
            'berlaku_sampai' => '2025-12-31',
            'status' => 'KEDALUWARSA',
        ]);

        // 5. Transaksi Laundry Contoh 1: DITERIMA dengan Uang Muka & Voucher
        $trx1 = TransaksiLaundry::create([
            'nomor_nota' => 'CW-202611-001',
            'pelanggan_id' => $pelanggan1->id,
            'petugas_id' => $fo->id,
            'voucher_id' => $voucher1->id,
            'tanggal_terima' => now()->subDay()->toDateString(),
            'status' => 'DITERIMA',
            'total_harga_saat_transaksi' => 57000,
            'diskon_voucher' => 10000,
            'total' => 47000,
            'uang_muka' => 20000,
            'sisa_bayar' => 27000,
            'status_pembayaran' => 'BELUM_LUNAS',
            'catatan' => 'Pakaian sehari-hari dan 1 pasang sepatu olahraga',
        ]);
        $voucher1->update(['status' => 'TERPAKAI']);

        DetailPakaian::create([
            'transaksi_laundry_id' => $trx1->id,
            'jenis_layanan_id' => $layananKomplit->id,
            'tarif_layanan_id' => $tarifKomplitReguler->id,
            'nama_item' => 'Pakaian Kiloan Campur',
            'berat_kg' => 4.5,
            'catatan_khusus' => 'Ada kemeja putih jangan dicampur warna luntur',
            'harga_satuan_snapshot' => 7000,
            'subtotal' => 31500, // di-round atau disesuaikan
        ]);

        DetailPakaian::create([
            'transaksi_laundry_id' => $trx1->id,
            'jenis_layanan_id' => $layananSepatu->id,
            'tarif_layanan_id' => $tarifSepatuReguler->id,
            'nama_item' => 'Sepatu Sneakers Adidas',
            'jumlah' => 1,
            'catatan_khusus' => 'Bahan kanvas warna abu-abu',
            'harga_satuan_snapshot' => 25000,
            'subtotal' => 25000,
        ]);

        RiwayatStatus::create([
            'transaksi_laundry_id' => $trx1->id,
            'petugas_id' => $fo->id,
            'status' => 'DITERIMA',
            'waktu_ubah' => now()->subDay(),
            'catatan' => 'Pakaian diterima di kasir Front Office oleh ' . $fo->name,
        ]);

        Pembayaran::create([
            'transaksi_laundry_id' => $trx1->id,
            'petugas_id' => $fo->id,
            'tanggal' => now()->subDay(),
            'jenis' => 'UANG_MUKA',
            'jumlah' => 20000,
            'metode' => 'TUNAI',
            'status' => 'LUNAS',
            'catatan' => 'Pembayaran uang muka awal transaksi',
        ]);

        // Transaksi Contoh 2: Status DISETRIKA dengan Laporan Kerusakan
        $trx2 = TransaksiLaundry::create([
            'nomor_nota' => 'CW-202611-002',
            'pelanggan_id' => $pelanggan3->id,
            'petugas_id' => $fo->id,
            'tanggal_terima' => now()->subDays(2)->toDateString(),
            'status' => 'DISETRIKA',
            'total_harga_saat_transaksi' => 35000,
            'diskon_voucher' => 0,
            'total' => 35000,
            'uang_muka' => 0,
            'sisa_bayar' => 35000,
            'status_pembayaran' => 'BELUM_LUNAS',
            'catatan' => 'Pakaian kuliah',
        ]);

        $detail2 = DetailPakaian::create([
            'transaksi_laundry_id' => $trx2->id,
            'jenis_layanan_id' => $layananKomplit->id,
            'tarif_layanan_id' => $tarifKomplitReguler->id,
            'nama_item' => 'Pakaian Harian',
            'berat_kg' => 5.0,
            'catatan_khusus' => 'Kemeja biru',
            'harga_satuan_snapshot' => 7000,
            'subtotal' => 35000,
        ]);

        RiwayatStatus::create([
            'transaksi_laundry_id' => $trx2->id,
            'petugas_id' => $fo->id,
            'status' => 'DITERIMA',
            'waktu_ubah' => now()->subDays(2),
            'catatan' => 'Diterima oleh petugas FO',
        ]);

        RiwayatStatus::create([
            'transaksi_laundry_id' => $trx2->id,
            'petugas_id' => $produksi->id,
            'status' => 'DICUCI',
            'waktu_ubah' => now()->subDays(2)->addHours(2),
            'catatan' => 'Memulai proses pencucian di mesin cuci #2',
        ]);

        RiwayatStatus::create([
            'transaksi_laundry_id' => $trx2->id,
            'petugas_id' => $produksi->id,
            'status' => 'DIKERINGKAN',
            'waktu_ubah' => now()->subDays(1)->addHours(4),
            'catatan' => 'Selesai pengeringan suhu sedang',
        ]);

        RiwayatStatus::create([
            'transaksi_laundry_id' => $trx2->id,
            'petugas_id' => $produksi->id,
            'status' => 'DISETRIKA',
            'waktu_ubah' => now()->subHours(6),
            'catatan' => 'Sedang dalam proses penyetrikaan uap',
        ]);

        // Laporan Kerusakan untuk Transaksi 2
        LaporanKompensasi::create([
            'transaksi_laundry_id' => $trx2->id,
            'detail_pakaian_id' => $detail2->id,
            'petugas_lapor_id' => $produksi->id,
            'jenis' => 'RUSAK',
            'deskripsi' => 'Terdapat kancing kemeja biru yang longgar/lepas saat proses pencucian.',
            'nilai_kompensasi' => 5000,
            'status_persetujuan' => 'MENUNGGU',
            'tanggal_laporan' => now()->toDateString(),
            'catatan_manajer' => null,
        ]);

        // Transaksi Contoh 3: Status SELESAI siap diambil
        $trx3 = TransaksiLaundry::create([
            'nomor_nota' => 'CW-202611-003',
            'pelanggan_id' => $pelanggan2->id, // Mitra Hotel (Boleh Bayar Tempo)
            'petugas_id' => $fo->id,
            'tanggal_terima' => now()->subDays(3)->toDateString(),
            'status' => 'SELESAI',
            'total_harga_saat_transaksi' => 88000,
            'diskon_voucher' => 0,
            'total' => 88000,
            'uang_muka' => 0,
            'sisa_bayar' => 88000,
            'status_pembayaran' => 'PIUTANG',
            'catatan' => 'Bedcover King Hotel Kamar 201-204',
        ]);

        DetailPakaian::create([
            'transaksi_laundry_id' => $trx3->id,
            'jenis_layanan_id' => $layananBedcover->id,
            'tarif_layanan_id' => $tarifBedcoverReguler->id,
            'nama_item' => 'Bedcover King Size',
            'jumlah' => 4,
            'catatan_khusus' => 'Warna putih polos hotel',
            'harga_satuan_snapshot' => 22000,
            'subtotal' => 88000,
        ]);

        RiwayatStatus::create([
            'transaksi_laundry_id' => $trx3->id,
            'petugas_id' => $fo->id,
            'status' => 'DITERIMA',
            'waktu_ubah' => now()->subDays(3),
            'catatan' => 'Barang diterima dari Hotel Grand Surya',
        ]);

        RiwayatStatus::create([
            'transaksi_laundry_id' => $trx3->id,
            'petugas_id' => $produksi->id,
            'status' => 'SELESAI',
            'waktu_ubah' => now()->subHours(2),
            'catatan' => 'Semua tahapan cuci & setrika selesai, sudah dipacking rapi',
        ]);

        // 6. Pengantaran (UC-05) Multi-stop Antar/Jemput oleh Kurir
        $pengantaran1 = Pengantaran::create([
            'kurir_id' => $kurir->id,
            'tanggal_jadwal' => now()->addHours(2),
            'status' => 'DALAM_PERJALANAN',
            'catatan_gagal' => null,
        ]);

        DetailPengantaran::create([
            'pengantaran_id' => $pengantaran1->id,
            'transaksi_laundry_id' => $trx3->id,
            'jenis_tugas' => 'ANTAR',
            'urutan_tujuan' => 1,
            'status_per_stop' => 'MENUNGGU',
            'alamat_tujuan' => $pelanggan2->alamat,
            'catatan_stop' => 'Antar ke resepsionis Hotel Grand Surya Kediri',
        ]);
    }
}
