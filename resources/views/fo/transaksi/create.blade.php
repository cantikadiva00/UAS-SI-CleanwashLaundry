@extends('layouts.app')

@section('title', 'Buat Transaksi Baru - CleanWash')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">

    <!-- Header Section -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="space-y-1">
            <h1 class="text-3xl font-black text-slate-800 tracking-tight">Penerimaan Pakaian & Transaksi Baru</h1>
            <p class="text-sm text-slate-500">Skenario UC-01 & UC-02: Input pakaian, hitung tarif berat/jumlah, kupon diskon, dan uang muka kasir</p>
        </div>
        <a href="{{ route('fo.transaksi.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-600 hover:text-slate-900 hover:bg-slate-100 flex items-center transition self-start sm:self-auto">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Daftar
        </a>
    </div>

    <form action="{{ route('fo.transaksi.store') }}" method="POST" id="formTransaksi" class="space-y-8">
        @csrf

        <!-- Bagian 1: Data Pelanggan -->
        <div class="bg-white p-8 sm:p-10 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <h3 class="font-extrabold text-slate-800 text-lg flex items-center">
                    <span class="w-8 h-8 rounded-xl bg-sky-100 text-sky-700 inline-flex items-center justify-center text-sm font-black mr-3 shadow-xs">1</span>
                    Identitas Pelanggan
                </h3>
                <a href="{{ route('fo.pelanggan.index') }}" target="_blank" class="text-sm font-bold text-sky-600 hover:text-sky-700 hover:underline flex items-center">
                    <i class="fa-solid fa-user-plus mr-1.5 text-xs"></i> Tambah Pelanggan Baru
                </a>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-bold text-slate-700">Pilih Pelanggan Terdaftar</label>
                <select name="pelanggan_id" id="selectPelanggan" required class="w-full py-3.5 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition font-medium">
                    <option value="">-- Pilih Pelanggan --</option>
                    @foreach($pelanggan as $p)
                        <option value="{{ $p->id }}" data-tempo="{{ $p->boleh_bayar_tempo ? '1' : '0' }}" data-alamat="{{ $p->alamat }}">
                            {{ $p->nama }} &mdash; {{ $p->no_telp }} {{ $p->boleh_bayar_tempo ? '(Hak Bayar Tempo Disetujui)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div id="infoPelanggan" class="hidden p-5 rounded-2xl bg-sky-50/80 border border-sky-100 text-sm text-sky-900 space-y-2">
                <div class="font-bold flex items-center text-sky-800">
                    <i class="fa-solid fa-location-dot mr-2 text-sky-600"></i> Alamat Domisili / Antar-Jemput:
                </div>
                <div id="alamatText" class="text-slate-700 pl-6 leading-relaxed"></div>
                <div id="tempoBadge" class="mt-2 font-bold text-purple-800 bg-purple-50 p-3 rounded-xl border border-purple-200/80 hidden flex items-center">
                    <i class="fa-solid fa-shield-check text-purple-600 mr-2 text-base"></i>
                    Pelanggan ini diizinkan sistem untuk pembayaran tempo (piutang resmi) saat serah terima pakaian.
                </div>
            </div>
        </div>

        <!-- Bagian 2: Detail Pakaian & Layanan -->
        <div class="bg-white p-8 sm:p-10 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-slate-100 pb-4 gap-3">
                <h3 class="font-extrabold text-slate-800 text-lg flex items-center">
                    <span class="w-8 h-8 rounded-xl bg-sky-100 text-sky-700 inline-flex items-center justify-center text-sm font-black mr-3 shadow-xs">2</span>
                    Rincian Pakaian & Layanan (Minimal 1 Item)
                </h3>
                <button type="button" id="btnTambahItem" class="px-4 py-2.5 bg-sky-50 hover:bg-sky-100 text-sky-700 font-extrabold rounded-xl text-sm transition flex items-center self-start sm:self-auto">
                    <i class="fa-solid fa-plus-circle mr-2"></i> Tambah Item Pakaian
                </button>
            </div>

            <div id="containerItems" class="space-y-6">
                <!-- Item Row Pertama -->
                <div class="item-row p-6 rounded-3xl bg-slate-50/80 border border-slate-200/80 space-y-4 relative hover:shadow-xs transition">
                    <button type="button" class="btn-hapus-item absolute top-4 right-4 text-slate-400 hover:text-red-500 hidden text-base p-2">
                        <i class="fa-solid fa-trash-can"></i>
                    </button>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-1 space-y-1.5">
                            <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Nama Item / Pakaian</label>
                            <input type="text" name="items[0][nama_item]" required placeholder="Contoh: Pakaian Harian / Jas Formal"
                                class="w-full py-3 px-4 text-sm bg-white border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none transition font-medium">
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Jenis Layanan</label>
                            <select name="items[0][jenis_layanan_id]" required class="select-layanan w-full py-3 px-4 text-sm bg-white border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none transition font-medium">
                                <option value="">-- Pilih Layanan --</option>
                                @foreach($layanan as $l)
                                    <option value="{{ $l->id }}" data-metode="{{ $l->metode_hitung }}" data-setrika="{{ $l->perlu_setrika ? '1' : '0' }}">
                                        {{ $l->nama }} ({{ $l->metode_hitung }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Tingkat Kecepatan & Tarif</label>
                            <select name="items[0][tarif_layanan_id]" required class="select-tarif w-full py-3 px-4 text-sm bg-white border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none transition font-medium">
                                <option value="">-- Pilih Layanan Dulu --</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-3 border-t border-slate-200/80">
                        <div class="input-qty-container space-y-1.5">
                            <label class="label-qty block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Kuantitas</label>
                            <div class="relative">
                                <input type="number" step="0.1" min="0.1" name="items[0][berat_kg]" value="1" required
                                    class="input-qty w-full py-3 px-4 text-sm bg-white border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none transition font-bold">
                                <span class="unit-text absolute right-4 top-3 text-sm font-extrabold text-slate-400">Kg / Pcs</span>
                            </div>
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Catatan Khusus Pakaian</label>
                            <input type="text" name="items[0][catatan_khusus]" placeholder="Contoh: Ada noda minyak, kancing lepas"
                                class="w-full py-3 px-4 text-sm bg-white border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none transition font-medium">
                        </div>

                        <div class="space-y-1.5">
                            <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Subtotal Item</label>
                            <div class="py-3 px-4 text-base font-black text-slate-800 bg-white border border-slate-200 rounded-2xl text-right item-subtotal">
                                Rp 0
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Bagian 3: Voucher & Uang Muka (UC-02) -->
        <div class="bg-white p-8 sm:p-10 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
            <div class="border-b border-slate-100 pb-4">
                <h3 class="font-extrabold text-slate-800 text-lg flex items-center">
                    <span class="w-8 h-8 rounded-xl bg-sky-100 text-sky-700 inline-flex items-center justify-center text-sm font-black mr-3 shadow-xs">3</span>
                    Voucher Diskon & Pembayaran Uang Muka (DP)
                </h3>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <!-- Voucher Input -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700">Kode Voucher Promo (Opsional)</label>
                    <input type="text" name="voucher_kode" id="inputVoucher" placeholder="Contoh: DISKON10K / CLEANWASH20"
                        class="w-full py-3.5 px-4 text-sm uppercase bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition font-extrabold tracking-wider">
                    <span class="text-xs text-slate-400 block">Sistem otomatis memverifikasi masa aktif kupon voucher saat transaksi disimpan.</span>
                </div>

                <!-- Uang Muka DP -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700">Nominal Uang Muka / DP Kasir (Rp)</label>
                    <input type="number" name="uang_muka" id="inputUangMuka" min="0" value="0"
                        class="w-full py-3.5 px-4 text-base bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition font-black">
                    <span class="text-xs text-slate-400 block">Isi 0 jika pembayaran akan dilunasi penuh saat pakaian diambil.</span>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 pt-2">
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700">Metode Pembayaran DP</label>
                    <select name="metode_pembayaran" class="w-full py-3.5 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition font-medium">
                        <option value="TUNAI">TUNAI (Cash di Loket)</option>
                        <option value="QRIS">QRIS (Scan Barcode)</option>
                        <option value="TRANSFER">TRANSFER BANK</option>
                    </select>
                </div>

                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700">Catatan Khusus Transaksi</label>
                    <input type="text" name="catatan" placeholder="Instruksi tambahan untuk tim cuci atau kurir..."
                        class="w-full py-3.5 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition font-medium">
                </div>
            </div>

            <!-- Ringkasan Perhitungan Realtime (Spacious, Roomy Padding) -->
            <div class="p-6 sm:p-8 rounded-3xl bg-slate-900 text-white mt-6 space-y-3.5 shadow-xl">
                <div class="flex justify-between text-sm text-slate-400 font-medium">
                    <span>Estimasi Total Bruto:</span>
                    <span id="lblTotalBruto" class="font-extrabold text-white text-base">Rp 0</span>
                </div>
                <div class="flex justify-between text-sm text-slate-400 font-medium">
                    <span>Potongan Voucher Diskon:</span>
                    <span id="lblDiskon" class="font-extrabold text-emerald-400">Diverifikasi otomatis saat disimpan</span>
                </div>
                <div class="flex justify-between text-slate-400 border-t border-slate-800 pt-4 text-base font-bold">
                    <span>Estimasi Sisa Tagihan (Belum Diskon):</span>
                    <span id="lblSisaBayar" class="text-amber-300 font-black text-xl sm:text-2xl">Rp 0</span>
                </div>
            </div>
        </div>

        <!-- Tombol Aksi Simpan -->
        <div class="flex justify-end items-center space-x-4 pt-2">
            <a href="{{ route('fo.transaksi.index') }}" class="px-6 py-3.5 bg-slate-200 hover:bg-slate-300 text-slate-700 font-extrabold rounded-2xl text-sm transition">
                Batal
            </a>
            <button type="submit" class="px-8 py-3.5 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-700 hover:to-indigo-700 text-white font-black rounded-2xl shadow-xl hover:shadow-2xl text-base transition flex items-center space-x-2">
                <i class="fa-solid fa-check-circle text-lg"></i>
                <span>Simpan Transaksi & Terbitkan Nota (DITERIMA)</span>
            </button>
        </div>
    </form>

</div>

@push('scripts')
<script>
    const dataTarif = @json($layanan->mapWithKeys(function($item) {
        return [$item->id => $item->tarif];
    }));

    let itemIndex = 1;

    document.getElementById('selectPelanggan').addEventListener('change', function() {
        const opt = this.options[this.selectedIndex];
        const infoDiv = document.getElementById('infoPelanggan');
        if (this.value) {
            infoDiv.classList.remove('hidden');
            document.getElementById('alamatText').textContent = opt.dataset.alamat || '-';
            const tempoBadge = document.getElementById('tempoBadge');
            if (opt.dataset.tempo === '1') {
                tempoBadge.classList.remove('hidden');
            } else {
                tempoBadge.classList.add('hidden');
            }
        } else {
            infoDiv.classList.add('hidden');
        }
    });

    function bindRowEvents(row) {
        const selectLayanan = row.querySelector('.select-layanan');
        const selectTarif = row.querySelector('.select-tarif');
        const inputQty = row.querySelector('.input-qty');
        const labelQty = row.querySelector('.label-qty');
        const unitText = row.querySelector('.unit-text');
        const subtotalEl = row.querySelector('.item-subtotal');
        const btnHapus = row.querySelector('.btn-hapus-item');

        selectLayanan.addEventListener('change', function() {
            const layananId = this.value;
            selectTarif.innerHTML = '<option value="">-- Pilih Kecepatan --</option>';

            if (layananId && dataTarif[layananId]) {
                const opt = this.options[this.selectedIndex];
                const metode = opt.dataset.metode;

                if (metode === 'BERAT') {
                    labelQty.textContent = 'Berat Cucian (Kg)';
                    unitText.textContent = 'Kg';
                    inputQty.setAttribute('name', inputQty.getAttribute('name').replace('jumlah', 'berat_kg'));
                    inputQty.setAttribute('step', '0.1');
                } else {
                    labelQty.textContent = 'Jumlah Item (Pcs)';
                    unitText.textContent = 'Pcs';
                    inputQty.setAttribute('name', inputQty.getAttribute('name').replace('berat_kg', 'jumlah'));
                    inputQty.setAttribute('step', '1');
                }

                dataTarif[layananId].forEach(t => {
                    const o = document.createElement('option');
                    o.value = t.id;
                    o.dataset.harga = t.harga_per_satuan;
                    o.textContent = `${t.tingkat_kecepatan} - Rp ${Number(t.harga_per_satuan).toLocaleString('id-ID')}`;
                    selectTarif.appendChild(o);
                });
            }
            hitungRow();
        });

        selectTarif.addEventListener('change', hitungRow);
        inputQty.addEventListener('input', hitungRow);

        if (btnHapus) {
            btnHapus.addEventListener('click', function() {
                row.remove();
                hitungTotalSemua();
            });
        }

        function hitungRow() {
            const qty = parseFloat(inputQty.value) || 0;
            const tarifOpt = selectTarif.options[selectTarif.selectedIndex];
            const harga = tarifOpt && tarifOpt.dataset.harga ? parseFloat(tarifOpt.dataset.harga) : 0;
            const subtotal = qty * harga;
            subtotalEl.textContent = 'Rp ' + subtotal.toLocaleString('id-ID');
            subtotalEl.dataset.subtotal = subtotal;
            hitungTotalSemua();
        }
    }

    function hitungTotalSemua() {
        let total = 0;
        document.querySelectorAll('.item-subtotal').forEach(el => {
            total += parseFloat(el.dataset.subtotal || 0);
        });

        const dp = parseFloat(document.getElementById('inputUangMuka').value || 0);
        const sisa = Math.max(0, total - dp);

        document.getElementById('lblTotalBruto').textContent = 'Rp ' + total.toLocaleString('id-ID');
        document.getElementById('lblSisaBayar').textContent = 'Rp ' + sisa.toLocaleString('id-ID');
    }

    document.getElementById('inputUangMuka').addEventListener('input', hitungTotalSemua);

    document.querySelectorAll('.item-row').forEach(bindRowEvents);

    document.getElementById('btnTambahItem').addEventListener('click', function() {
        const container = document.getElementById('containerItems');
        const firstRow = container.querySelector('.item-row');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelectorAll('input, select').forEach(el => {
            const name = el.getAttribute('name');
            if (name) {
                el.setAttribute('name', name.replace(/\[\d+\]/, `[${itemIndex}]`));
            }
            if (el.tagName === 'INPUT' && el.type !== 'number') {
                el.value = '';
            }
        });

        newRow.querySelector('.btn-hapus-item').classList.remove('hidden');
        newRow.querySelector('.item-subtotal').textContent = 'Rp 0';
        newRow.querySelector('.item-subtotal').dataset.subtotal = '0';

        container.appendChild(newRow);
        bindRowEvents(newRow);
        itemIndex++;
    });
</script>
@endpush
@endsection
