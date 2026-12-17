<?php

namespace Tests\Feature;

use App\Models\DetailPakaian;
use App\Models\JenisLayanan;
use App\Models\Pelanggan;
use App\Models\Pengantaran;
use App\Models\TarifLayanan;
use App\Models\TransaksiLaundry;
use App\Models\User;
use App\Models\Voucher;
use Tests\TestCase;

class CleanWashTest extends TestCase
{
    public function test_public_tracking_page_renders_successfully(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
        $response->assertSee('Lacak Pengerjaan Cucian Anda');

        // Test tracking by nota
        $trx = TransaksiLaundry::first();
        if ($trx) {
            $response = $this->get('/?q=' . $trx->nomor_nota);
            $response->assertStatus(200);
            $response->assertSee($trx->nomor_nota);
            $response->assertSee($trx->pelanggan->nama);
        }
    }

    public function test_register_page_renders_and_allows_staff_registration(): void
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertSee('Pendaftaran Akun Petugas');

        $email = 'staf_' . rand(1000, 9999) . '@cleanwash.com';
        $postResponse = $this->post('/register', [
            'name' => 'Staf Baru',
            'email' => $email,
            'role' => 'fo',
            'no_telp' => '081299998888',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $postResponse->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'email' => $email,
            'role' => 'fo',
        ]);
    }

    public function test_login_and_dashboard(): void
    {
        $user = User::where('role', 'admin')->first();
        $this->assertNotNull($user);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Selamat Datang');
    }

    public function test_front_office_create_transaction_with_voucher_and_dp(): void
    {
        $fo = User::where('role', 'fo')->first();
        $pelanggan = Pelanggan::first();
        $layanan = JenisLayanan::first();
        $tarif = TarifLayanan::where('jenis_layanan_id', $layanan->id)->first();

        $voucherKode = 'TESTVOUCHER_' . rand(100, 999);
        $voucher = Voucher::create([
            'nomor_voucher' => $voucherKode,
            'nilai' => 5000,
            'berlaku_sampai' => now()->addDays(5)->toDateString(),
            'status' => 'TERSEDIA',
        ]);

        $postData = [
            'pelanggan_id' => $pelanggan->id,
            'voucher_kode' => $voucherKode,
            'uang_muka' => 10000,
            'items' => [
                [
                    'nama_item' => 'Cucian Kaos dan Celana',
                    'jenis_layanan_id' => $layanan->id,
                    'tarif_layanan_id' => $tarif->id,
                    'berat_kg' => 3.0,
                    'catatan_khusus' => 'Ada kaos merah hati-hati',
                ]
            ],
            'catatan' => 'Selesai tepat waktu',
        ];

        $response = $this->actingAs($fo)->post(route('fo.transaksi.store'), $postData);
        $response->assertRedirect();

        $trx = TransaksiLaundry::where('pelanggan_id', $pelanggan->id)->latest()->first();
        $this->assertNotNull($trx);
        $this->assertEquals(5000, $trx->diskon_voucher);
        $this->assertEquals(10000, $trx->uang_muka);
        $this->assertEquals('DITERIMA', $trx->status);
        $this->assertDatabaseHas('riwayat_status', [
            'transaksi_laundry_id' => $trx->id,
            'status' => 'DITERIMA',
        ]);
    }

    public function test_timbang_ulang_recalculates_subtotal_and_total(): void
    {
        $fo = User::where('role', 'fo')->first();
        $trx = TransaksiLaundry::where('status', '!=', 'SELESAI')->has('detailPakaian')->first();
        $this->assertNotNull($trx);

        $detail = $trx->detailPakaian()->whereNotNull('berat_kg')->first();
        if ($detail) {
            $beratBaru = $detail->berat_kg + 2.0;
            $response = $this->actingAs($fo)->post(route('fo.transaksi.timbangUlang', $trx->id), [
                'detail_id' => $detail->id,
                'berat_baru' => $beratBaru,
                'alasan' => 'Penimbangan ulang di loket kasir',
            ]);

            $response->assertRedirect();
            $detail->refresh();
            $this->assertEquals($beratBaru, $detail->berat_kg);
        }
    }

    public function test_produksi_status_update_and_skip_setrika_for_non_iron_service(): void
    {
        $produksi = User::where('role', 'produksi')->first();
        $pelanggan = Pelanggan::first();

        // Layanan tanpa setrika (misal cuci sepatu)
        $layananSepatu = JenisLayanan::where('perlu_setrika', false)->first();
        $tarif = TarifLayanan::where('jenis_layanan_id', $layananSepatu->id)->first();

        $trx = TransaksiLaundry::create([
            'nomor_nota' => 'CW-SEPATU-' . rand(1000, 9999),
            'pelanggan_id' => $pelanggan->id,
            'tanggal_terima' => now()->toDateString(),
            'status' => 'DIKERINGKAN',
            'total_harga_saat_transaksi' => 25000,
            'total' => 25000,
            'sisa_bayar' => 25000,
        ]);

        DetailPakaian::create([
            'transaksi_laundry_id' => $trx->id,
            'jenis_layanan_id' => $layananSepatu->id,
            'tarif_layanan_id' => $tarif->id,
            'nama_item' => 'Sepatu Olahraga',
            'jumlah' => 1,
            'harga_satuan_snapshot' => 25000,
            'subtotal' => 25000,
        ]);

        // Coba kirim status DISETRIKA -> sistem otomatis melompat ke SELESAI karena sepatu tidak disetrika!
        $response = $this->actingAs($produksi)->post(route('produksi.updateStatus', $trx->id), [
            'status_tujuan' => 'DISETRIKA',
        ]);

        $response->assertRedirect();
        $trx->refresh();
        $this->assertEquals('SELESAI', $trx->status);
    }

    public function test_uc04_ambil_pakaian_withholding_when_not_paid_and_no_tempo(): void
    {
        $fo = User::where('role', 'fo')->first();
        $pelanggan = Pelanggan::create([
            'nama' => 'User Non Tempo',
            'no_telp' => '0812334455',
            'alamat' => 'Kediri',
            'boleh_bayar_tempo' => false, // Tidak boleh tempo
        ]);

        $trx = TransaksiLaundry::create([
            'nomor_nota' => 'CW-NOTEMPO-' . rand(1000, 9999),
            'pelanggan_id' => $pelanggan->id,
            'tanggal_terima' => now()->toDateString(),
            'status' => 'SELESAI',
            'total_harga_saat_transaksi' => 50000,
            'total' => 50000,
            'sisa_bayar' => 50000,
            'status_pembayaran' => 'BELUM_LUNAS',
        ]);

        // Request ambil pakaian tanpa pelunasan
        $response = $this->actingAs($fo)->post(route('fo.transaksi.ambilPelunasan', $trx->id), []);
        // Harus ditahan sistem dan muncul flash error
        $response->assertSessionHas('error');
    }

    public function test_uc05_kurir_delivery_failure_and_reschedule(): void
    {
        $kurir = User::where('role', 'kurir')->first();
        $antar = Pengantaran::first();
        $this->assertNotNull($antar);

        $response = $this->actingAs($kurir)->post(route('kurir.updateStatus', $antar->id), [
            'status' => 'GAGAL',
            'catatan_gagal' => 'Rumah terkunci dan pelanggan tidak merespon telepon',
            'tanggal_jadwal_ulang' => now()->addDay()->format('Y-m-d H:i:s'),
        ]);

        $response->assertRedirect();
        $antar->refresh();
        $this->assertEquals('GAGAL', $antar->status);
        $this->assertNotNull($antar->tanggal_jadwal_ulang);
    }
}
