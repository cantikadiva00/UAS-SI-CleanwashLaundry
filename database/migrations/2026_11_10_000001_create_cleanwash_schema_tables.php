<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Modify or extend users table
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('fo')->after('email'); // admin, fo, produksi, kurir
            $table->string('no_telp')->nullable()->after('role');
            $table->boolean('is_active')->default(true)->after('no_telp');
        });

        // 2. Pelanggan table
        Schema::create('pelanggan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('no_telp');
            $table->text('alamat');
            $table->boolean('boleh_bayar_tempo')->default(false);
            $table->timestamps();
        });

        // 3. Jenis Layanan table
        Schema::create('jenis_layanan', function (Blueprint $table) {
            $table->id();
            $table->string('nama'); // Cuci Komplit, Cuci Kering, Setrika Saja, Cuci Sepatu, dll
            $table->enum('metode_hitung', ['BERAT', 'JUMLAH']);
            $table->boolean('perlu_setrika')->default(true);
            $table->json('daftar_tahap_proses')->nullable(); // Tahapan wajib untuk jenis layanan ini
            $table->timestamps();
        });

        // 4. Tarif Layanan table
        Schema::create('tarif_layanan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanan')->cascadeOnDelete();
            $table->enum('tingkat_kecepatan', ['REGULER', 'EXPRESS', 'KILAT']);
            $table->decimal('harga_per_satuan', 12, 2);
            $table->date('berlaku_mulai');
            $table->date('berlaku_sampai')->nullable();
            $table->timestamps();
        });

        // 5. Voucher table
        Schema::create('voucher', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_voucher')->unique();
            $table->decimal('nilai', 12, 2);
            $table->date('berlaku_sampai');
            $table->enum('status', ['TERSEDIA', 'TERPAKAI', 'KEDALUWARSA'])->default('TERSEDIA');
            $table->timestamps();
        });

        // 6. Transaksi Laundry table
        Schema::create('transaksi_laundry', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_nota')->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->cascadeOnDelete();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('voucher_id')->nullable()->constrained('voucher')->nullOnDelete();
            $table->date('tanggal_terima');
            $table->enum('status', ['DITERIMA', 'DICUCI', 'DIKERINGKAN', 'DISETRIKA', 'SELESAI'])->default('DITERIMA');
            $table->decimal('total_harga_saat_transaksi', 12, 2)->default(0);
            $table->decimal('diskon_voucher', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->decimal('uang_muka', 12, 2)->default(0);
            $table->decimal('sisa_bayar', 12, 2)->default(0);
            $table->enum('status_pembayaran', ['BELUM_LUNAS', 'LUNAS', 'PIUTANG'])->default('BELUM_LUNAS');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // 7. Detail Pakaian table
        Schema::create('detail_pakaian', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_laundry_id')->constrained('transaksi_laundry')->cascadeOnDelete();
            $table->foreignId('jenis_layanan_id')->constrained('jenis_layanan')->cascadeOnDelete();
            $table->foreignId('tarif_layanan_id')->nullable()->constrained('tarif_layanan')->nullOnDelete();
            $table->string('nama_item');
            $table->decimal('berat_kg', 8, 2)->nullable();
            $table->integer('jumlah')->nullable();
            $table->string('catatan_khusus')->nullable();
            $table->decimal('harga_satuan_snapshot', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->timestamps();
        });

        // 8. Riwayat Status table
        Schema::create('riwayat_status', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_laundry_id')->constrained('transaksi_laundry')->cascadeOnDelete();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['DITERIMA', 'DICUCI', 'DIKERINGKAN', 'DISETRIKA', 'SELESAI']);
            $table->timestamp('waktu_ubah')->useCurrent();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // 9. Pembayaran table
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_laundry_id')->constrained('transaksi_laundry')->cascadeOnDelete();
            $table->foreignId('petugas_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('tanggal');
            $table->enum('jenis', ['UANG_MUKA', 'PELUNASAN']);
            $table->decimal('jumlah', 12, 2);
            $table->string('metode')->default('TUNAI'); // TUNAI, QRIS, TRANSFER
            $table->enum('status', ['LUNAS', 'PENDING', 'PIUTANG'])->default('LUNAS');
            $table->text('catatan')->nullable();
            $table->timestamps();
        });

        // 10. Laporan Kompensasi table
        Schema::create('laporan_kompensasi', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaksi_laundry_id')->constrained('transaksi_laundry')->cascadeOnDelete();
            $table->foreignId('detail_pakaian_id')->nullable()->constrained('detail_pakaian')->nullOnDelete();
            $table->foreignId('petugas_lapor_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('disetujui_oleh_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('jenis', ['RUSAK', 'HILANG']);
            $table->text('deskripsi');
            $table->decimal('nilai_kompensasi', 12, 2)->default(0);
            $table->enum('status_persetujuan', ['MENUNGGU', 'DISETUJUI', 'DITOLAK'])->default('MENUNGGU');
            $table->date('tanggal_laporan');
            $table->text('catatan_manajer')->nullable();
            $table->timestamps();
        });

        // 11. Pengantaran table
        Schema::create('pengantaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kurir_id')->constrained('users')->cascadeOnDelete();
            $table->dateTime('tanggal_jadwal');
            $table->enum('status', ['MENUNGGU', 'DIAMBIL', 'DALAM_PERJALANAN', 'DITERIMA', 'GAGAL'])->default('MENUNGGU');
            $table->text('catatan_gagal')->nullable();
            $table->dateTime('tanggal_jadwal_ulang')->nullable();
            $table->timestamps();
        });

        // 12. Detail Pengantaran table
        Schema::create('detail_pengantaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengantaran_id')->constrained('pengantaran')->cascadeOnDelete();
            $table->foreignId('transaksi_laundry_id')->constrained('transaksi_laundry')->cascadeOnDelete();
            $table->enum('jenis_tugas', ['JEMPUT', 'ANTAR']);
            $table->integer('urutan_tujuan')->default(1);
            $table->enum('status_per_stop', ['MENUNGGU', 'SELESAI', 'GAGAL'])->default('MENUNGGU');
            $table->text('alamat_tujuan');
            $table->text('catatan_stop')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pengantaran');
        Schema::dropIfExists('pengantaran');
        Schema::dropIfExists('laporan_kompensasi');
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('riwayat_status');
        Schema::dropIfExists('detail_pakaian');
        Schema::dropIfExists('transaksi_laundry');
        Schema::dropIfExists('voucher');
        Schema::dropIfExists('tarif_layanan');
        Schema::dropIfExists('jenis_layanan');
        Schema::dropIfExists('pelanggan');

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'no_telp', 'is_active']);
        });
    }
};
