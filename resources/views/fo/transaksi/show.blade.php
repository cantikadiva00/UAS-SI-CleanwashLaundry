@extends('layouts.app')

@section('title', 'Rincian Nota ' . $transaksi->nomor_nota . ' - CleanWash')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">

    <!-- Action Bar (Kembali & Print) -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
        <a href="{{ route('fo.transaksi.index') }}" class="px-4 py-2.5 rounded-xl border border-slate-200 text-sm font-bold text-slate-600 hover:text-slate-900 hover:bg-slate-100 flex items-center transition self-start sm:self-auto">
            <i class="fa-solid fa-arrow-left mr-2"></i> Kembali ke Daftar Transaksi
        </a>
        <div class="flex items-center space-x-3">
            <button onclick="window.print()" class="px-5 py-2.5 bg-slate-800 hover:bg-slate-700 text-white font-extrabold rounded-2xl text-sm transition flex items-center shadow-sm">
                <i class="fa-solid fa-print mr-2 text-base"></i> Cetak Nota / Struk
            </button>
        </div>
    </div>

    <!-- Main Card Nota (Spacious, Roomy Padding) -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-xl overflow-hidden">

        <!-- Header Struk Nota -->
        <div class="p-8 sm:p-10 bg-gradient-to-r from-sky-600 via-sky-700 to-indigo-700 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-6">
            <div class="space-y-1">
                <div class="flex items-center space-x-3">
                    <span class="w-12 h-12 rounded-2xl bg-white/20 flex items-center justify-center font-bold text-2xl shadow-inner"><i class="fa-solid fa-shirt"></i></span>
                    <span class="font-black text-3xl tracking-tight">Clean<span class="text-sky-200">Wash</span></span>
                </div>
                <div class="text-sm text-sky-100 font-semibold pt-1">Jasa Cuci Kiloan & Satuan Modern Terpercaya</div>
                <div class="text-xs text-sky-200 font-medium">Jl. Dhoho No. 99, Kota Kediri &bull; Telp/WA: 0812-3456-7890</div>
            </div>

            <div class="sm:text-right space-y-1">
                <div class="text-xs font-extrabold uppercase tracking-widest text-sky-200">Nomor Nota Transaksi</div>
                <div class="text-3xl font-black font-mono tracking-wider">{{ $transaksi->nomor_nota }}</div>
                <div class="text-sm text-sky-100 font-medium">Diterima: <strong>{{ \Carbon\Carbon::parse($transaksi->tanggal_terima)->isoFormat('D MMMM Y') }}</strong></div>
            </div>
        </div>

        <!-- Pelanggan & Status Info (Spacious Padding) -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 p-8 bg-slate-50 border-b border-slate-200/80 text-sm">
            <div class="space-y-1">
                <span class="font-extrabold uppercase tracking-wider text-xs text-slate-400 block">Identitas Pelanggan</span>
                <div class="font-black text-lg text-slate-800">{{ $transaksi->pelanggan->nama }}</div>
                <div class="text-slate-600 font-medium">{{ $transaksi->pelanggan->no_telp }}</div>
                <div class="text-slate-500 text-xs sm:text-sm leading-relaxed">{{ $transaksi->pelanggan->alamat }}</div>
                @if($transaksi->pelanggan->boleh_bayar_tempo)
                    <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-extrabold bg-purple-100 text-purple-700">
                        <i class="fa-solid fa-shield-check mr-1.5"></i> Otorisasi Bayar Tempo Aktif
                    </span>
                @endif
            </div>

            <div class="space-y-2">
                <span class="font-extrabold uppercase tracking-wider text-xs text-slate-400 block">Status Pengerjaan</span>
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-black
                    @if($transaksi->status === 'SELESAI') bg-emerald-100 text-emerald-800
                    @elseif($transaksi->status === 'DISETRIKA') bg-indigo-100 text-indigo-800
                    @elseif($transaksi->status === 'DIKERINGKAN') bg-amber-100 text-amber-800
                    @elseif($transaksi->status === 'DICUCI') bg-blue-100 text-blue-800
                    @else bg-slate-200 text-slate-700 @endif">
                    <i class="fa-solid fa-circle-dot mr-2 text-[9px] animate-pulse"></i> {{ $transaksi->status }}
                </span>
                <div class="text-slate-500 text-xs sm:text-sm font-medium pt-1">
                    Petugas Kasir: <strong class="text-slate-700">{{ $transaksi->petugas ? $transaksi->petugas->name : 'Azizah Rahma (FO)' }}</strong>
                </div>
            </div>

            <div class="space-y-2">
                <span class="font-extrabold uppercase tracking-wider text-xs text-slate-400 block">Status Pembayaran</span>
                <span class="inline-flex items-center px-4 py-1.5 rounded-full text-sm font-black
                    @if($transaksi->status_pembayaran === 'LUNAS') bg-emerald-100 text-emerald-800
                    @elseif($transaksi->status_pembayaran === 'PIUTANG') bg-purple-100 text-purple-800
                    @else bg-rose-100 text-rose-800 @endif">
                    {{ $transaksi->status_pembayaran }}
                </span>
                <div class="text-slate-500 text-sm font-medium pt-1">
                    Sisa Tagihan: <strong class="text-slate-900 text-base">Rp {{ number_format($transaksi->sisa_bayar, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>

        <!-- Tabel Item Cucian (Roomy Table Padding & Readable Font) -->
        <div class="p-8 sm:p-10 space-y-6">
            <div class="flex items-center justify-between">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-slate-400">Rincian Item Pakaian</h3>
                <span class="text-sm font-extrabold text-slate-700 bg-slate-100 px-3 py-1 rounded-xl">{{ $transaksi->detailPakaian->count() }} Item Terdaftar</span>
            </div>

            <div class="overflow-x-auto border border-slate-200 rounded-3xl">
                <table class="w-full text-left text-sm border-collapse">
                    <thead class="bg-slate-50 text-slate-500 font-extrabold text-xs uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="p-4 sm:p-5">Nama Pakaian / Item</th>
                            <th class="p-4 sm:p-5">Layanan & Kecepatan</th>
                            <th class="p-4 sm:p-5">Kuantitas</th>
                            <th class="p-4 sm:p-5">Tarif Satuan (Snapshot)</th>
                            <th class="p-4 sm:p-5 text-right">Subtotal</th>
                            <th class="p-4 sm:p-5 text-center no-print">Timbang Ulang</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 font-medium">
                        @foreach($transaksi->detailPakaian as $item)
                            <tr>
                                <td class="p-4 sm:p-5 font-black text-slate-800">
                                    {{ $item->nama_item }}
                                    @if($item->catatan_khusus)
                                        <div class="text-xs text-amber-700 mt-1 font-semibold flex items-center">
                                            <i class="fa-solid fa-triangle-exclamation mr-1.5"></i> {{ $item->catatan_khusus }}
                                        </div>
                                    @endif
                                </td>
                                <td class="p-4 sm:p-5 text-slate-600">
                                    {{ $item->jenisLayanan->nama }}
                                    @if($item->tarifLayanan)
                                        <span class="block text-xs text-slate-400 font-semibold">({{ $item->tarifLayanan->tingkat_kecepatan }})</span>
                                    @endif
                                </td>
                                <td class="p-4 sm:p-5 font-bold text-slate-800">
                                    {{ $item->jenisLayanan->metode_hitung === 'BERAT' ? $item->berat_kg . ' Kg' : $item->jumlah . ' Pcs' }}
                                </td>
                                <td class="p-4 sm:p-5 text-slate-600">
                                    Rp {{ number_format($item->harga_satuan_snapshot, 0, ',', '.') }}
                                </td>
                                <td class="p-4 sm:p-5 text-right font-black text-slate-900 text-base">
                                    Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                </td>
                                <td class="p-4 sm:p-5 text-center no-print">
                                    @if($item->jenisLayanan->metode_hitung === 'BERAT' && $transaksi->status !== 'SELESAI')
                                        <button type="button" onclick="openModalTimbangUlang({{ $item->id }}, '{{ $item->nama_item }}', {{ $item->berat_kg }})"
                                            class="px-3 py-1.5 bg-amber-50 text-amber-700 hover:bg-amber-100 font-extrabold rounded-xl text-xs transition">
                                            <i class="fa-solid fa-scale-balanced mr-1"></i> Timbang Ulang
                                        </button>
                                    @else
                                        <span class="text-slate-300">-</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Kalkulasi Tagihan (Spacious) -->
            <div class="flex flex-col sm:flex-row justify-between items-start gap-6 pt-4">
                <div class="text-sm text-slate-500 max-w-md w-full">
                    @if($transaksi->catatan)
                        <div class="p-5 rounded-2xl bg-slate-50 border border-slate-200">
                            <span class="font-extrabold text-slate-800 block mb-1">Catatan Transaksi:</span>
                            {{ $transaksi->catatan }}
                        </div>
                    @endif
                </div>

                <div class="w-full sm:w-80 bg-slate-50 p-6 rounded-3xl border border-slate-200/80 text-sm space-y-3">
                    <div class="flex justify-between text-slate-600 font-medium">
                        <span>Total Bruto:</span>
                        <span>Rp {{ number_format($transaksi->total_harga_saat_transaksi, 0, ',', '.') }}</span>
                    </div>

                    @if($transaksi->diskon_voucher > 0)
                        <div class="flex justify-between text-emerald-600 font-extrabold">
                            <span>Voucher ({{ $transaksi->voucher ? $transaksi->voucher->nomor_voucher : '' }}):</span>
                            <span>- Rp {{ number_format($transaksi->diskon_voucher, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between text-slate-800 font-extrabold pt-2 border-t border-slate-200 text-base">
                        <span>Total Bersih:</span>
                        <span>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</span>
                    </div>

                    <div class="flex justify-between text-blue-600 font-medium">
                        <span>Uang Muka (DP):</span>
                        <span>Rp {{ number_format($transaksi->uang_muka, 0, ',', '.') }}</span>
                    </div>

                    @php
                        $kompensasiDisetujui = $transaksi->laporanKompensasi->where('status_persetujuan', 'DISETUJUI')->sum('nilai_kompensasi');
                    @endphp
                    @if($kompensasiDisetujui > 0)
                        <div class="flex justify-between text-purple-600 font-bold">
                            <span>Kredit Kompensasi:</span>
                            <span>- Rp {{ number_format($kompensasiDisetujui, 0, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between text-lg font-black text-slate-900 pt-3 border-t border-slate-200">
                        <span>Sisa Tagihan:</span>
                        <span class="{{ $transaksi->sisa_bayar > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                            Rp {{ number_format($transaksi->sisa_bayar, 0, ',', '.') }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Box Tindakan Kasir: Serah Terima & Pelunasan (UC-04) (no-print) -->
        <div class="p-8 bg-slate-900 text-white border-t border-slate-800 no-print">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                <div class="space-y-1">
                    <h4 class="font-black text-lg flex items-center">
                        <i class="fa-solid fa-cash-register text-amber-400 mr-3 text-xl"></i>
                        Proses Pengambilan Pakaian & Pelunasan (UC-04)
                    </h4>
                    <p class="text-sm text-slate-300">
                        Pakaian hanya dapat diserahkan bila status cucian sudah <strong class="text-amber-300">SELESAI</strong> dan tagihan lunas atau memiliki otorisasi piutang tempo.
                    </p>
                </div>

                <div>
                    <button type="button" onclick="document.getElementById('modalPengambilan').classList.remove('hidden')"
                        class="px-6 py-3.5 bg-emerald-500 hover:bg-emerald-600 text-white font-black rounded-2xl shadow-xl hover:shadow-2xl text-sm transition flex items-center shrink-0 space-x-2">
                        <i class="fa-solid fa-hand-holding-dollar text-lg"></i>
                        <span>Serah Terima & Bayar</span>
                    </button>
                </div>
            </div>
        </div>

        <!-- Riwayat Status & Log Pembayaran (Spacious) -->
        <div class="p-8 sm:p-10 bg-slate-50 border-t border-slate-200/80 space-y-5">
            <h4 class="text-xs sm:text-sm font-extrabold uppercase tracking-wider text-slate-400">
                <i class="fa-solid fa-clock-rotate-left mr-2"></i> Riwayat Perubahan Status & Log Aktivitas
            </h4>
            <div class="space-y-3">
                @foreach($transaksi->riwayatStatus as $log)
                    <div class="flex items-start text-sm space-x-4 bg-white p-4 rounded-2xl border border-slate-200/60 shadow-xs">
                        <div class="w-8 h-8 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center font-bold text-xs shrink-0 mt-0.5">
                            <i class="fa-solid fa-clock-rotate-left"></i>
                        </div>
                        <div class="flex-1">
                            <div class="flex justify-between items-center">
                                <span class="font-extrabold text-slate-800">[{{ $log->status }}] {{ $log->petugas ? 'oleh ' . $log->petugas->name : '' }}</span>
                                <span class="text-xs text-slate-400 font-semibold">{{ \Carbon\Carbon::parse($log->waktu_ubah)->isoFormat('D MMM Y, HH:mm') }} WIB</span>
                            </div>
                            <p class="text-slate-600 mt-1 leading-relaxed">{{ $log->catatan }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

    </div>

</div>

<!-- Modal 1: Timbang Ulang Berat (Alt-3 & Alt-4) -->
<div id="modalTimbangUlang" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-8 shadow-2xl border border-slate-200 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h3 class="font-black text-slate-800 text-base flex items-center">
                <i class="fa-solid fa-scale-balanced text-amber-500 mr-2.5"></i>
                Timbang Ulang Berat (Skenario Alt-3)
            </h3>
            <button onclick="closeModalTimbangUlang()" class="text-slate-400 hover:text-slate-700 p-2"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>

        <form action="{{ route('fo.transaksi.timbangUlang', $transaksi->id) }}" method="POST" class="space-y-5">
            @csrf
            <input type="hidden" name="detail_id" id="timbangDetailId">

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Nama Item Pakaian</label>
                <input type="text" id="timbangNamaItem" readonly class="w-full py-3 px-4 text-sm bg-slate-100 rounded-2xl font-black text-slate-700">
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Berat Terbaru Hasil Timbang Ulang (Kg)</label>
                <input type="number" step="0.1" min="0.1" name="berat_baru" id="timbangBeratBaru" required
                    class="w-full py-3 px-4 text-base bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none font-black">
                <span class="text-xs text-slate-400 block">Sistem otomatis menghitung ulang subtotal & total serta mencatat perubahan di riwayat audit.</span>
            </div>

            <div class="space-y-1.5">
                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Alasan Penimbangan Ulang</label>
                <input type="text" name="alasan" placeholder="Contoh: Koreksi timbangan digital kasir"
                    class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:outline-none">
            </div>

            <div class="flex justify-end space-x-3 pt-3 border-t border-slate-100">
                <button type="button" onclick="closeModalTimbangUlang()" class="px-5 py-3 bg-slate-200 rounded-2xl text-sm font-extrabold text-slate-700">Batal</button>
                <button type="submit" class="px-6 py-3 bg-amber-500 hover:bg-amber-600 text-white rounded-2xl text-sm font-black shadow-lg">
                    Simpan & Hitung Ulang Nota
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal 2: Serah Terima & Pelunasan (UC-04) -->
<div id="modalPengambilan" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm z-50 flex items-center justify-center hidden p-4">
    <div class="bg-white rounded-3xl max-w-xl w-full p-8 shadow-2xl border border-slate-200 space-y-6">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <h3 class="font-black text-slate-800 text-lg flex items-center">
                <i class="fa-solid fa-box-check text-emerald-500 mr-2.5"></i>
                Pengambilan Pakaian & Pelunasan (UC-04)
            </h3>
            <button onclick="document.getElementById('modalPengambilan').classList.add('hidden')" class="text-slate-400 hover:text-slate-700 p-2"><i class="fa-solid fa-xmark text-lg"></i></button>
        </div>

        <div class="p-5 rounded-3xl bg-slate-50 border border-slate-200 text-sm space-y-2">
            <div class="flex justify-between">
                <span class="text-slate-500 font-medium">Status Cucian Saat Ini:</span>
                <span class="font-black {{ $transaksi->status === 'SELESAI' ? 'text-emerald-600' : 'text-amber-600' }}">
                    {{ $transaksi->status }} {{ $transaksi->status === 'SELESAI' ? '✓ (Siap Diambil)' : '✗ (Belum Selesai)' }}
                </span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500 font-medium">Sisa Tagihan Belum Dibayar:</span>
                <span class="font-black text-rose-600 text-base">Rp {{ number_format($transaksi->sisa_bayar, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between">
                <span class="text-slate-500 font-medium">Hak Bayar Tempo:</span>
                <span class="font-black {{ $transaksi->pelanggan->boleh_bayar_tempo ? 'text-purple-600' : 'text-slate-500' }}">
                    {{ $transaksi->pelanggan->boleh_bayar_tempo ? 'DISETUJUI (Boleh Piutang)' : 'TIDAK TERSEDIA (Wajib Lunas)' }}
                </span>
            </div>
        </div>

        @if($transaksi->status !== 'SELESAI')
            <div class="p-5 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-sm leading-relaxed">
                <i class="fa-solid fa-triangle-exclamation mr-2 font-black text-amber-600"></i>
                Pakaian belum dapat diserahkan karena status masih <strong>{{ $transaksi->status }}</strong>. Mohon tunggu tim produksi cuci menyelesaikan pengerjaan.
            </div>
        @else
            <form action="{{ route('fo.transaksi.ambilPelunasan', $transaksi->id) }}" method="POST" class="space-y-6">
                @csrf

                @if($transaksi->sisa_bayar > 0)
                    <div class="space-y-4">
                        <label class="flex items-center text-sm font-extrabold text-slate-800">
                            <input type="checkbox" name="bayar_pelunasan" value="1" checked class="rounded-lg border-slate-300 text-sky-600 mr-3 w-4 h-4">
                            Lakukan Pembayaran Pelunasan Sekarang
                        </label>

                        <div class="grid grid-cols-2 gap-4">
                            <div class="space-y-1.5">
                                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Nominal Bayar (Rp)</label>
                                <input type="number" name="nominal_bayar" value="{{ $transaksi->sisa_bayar }}" max="{{ $transaksi->sisa_bayar }}" min="1"
                                    class="w-full py-3 px-4 text-base bg-slate-50 border border-slate-200 rounded-2xl font-black">
                            </div>
                            <div class="space-y-1.5">
                                <label class="block text-xs font-extrabold uppercase text-slate-600 tracking-wider">Metode Bayar</label>
                                <select name="metode_pembayaran" class="w-full py-3 px-4 text-sm bg-slate-50 border border-slate-200 rounded-2xl font-medium">
                                    <option value="TUNAI">TUNAI</option>
                                    <option value="QRIS">QRIS</option>
                                    <option value="TRANSFER">TRANSFER BANK</option>
                                </select>
                            </div>
                        </div>

                        @if(!$transaksi->pelanggan->boleh_bayar_tempo)
                            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs sm:text-sm">
                                <i class="fa-solid fa-circle-exclamation mr-1.5 text-rose-600"></i> Pelanggan tidak memiliki hak tempo. Sistem akan menolak serah terima jika tagihan belum lunas 100%.
                            </div>
                        @else
                            <div class="p-4 rounded-2xl bg-purple-50 border border-purple-200 text-purple-800 text-xs sm:text-sm">
                                <i class="fa-solid fa-circle-info mr-1.5 text-purple-600"></i> Jika ada sisa saldo, tagihan otomatis tercatat sebagai <strong>PIUTANG</strong> berizin.
                            </div>
                        @endif
                    </div>
                @else
                    <div class="p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-900 text-sm font-semibold">
                        <i class="fa-solid fa-check-circle mr-2 text-emerald-600 text-lg"></i> Transaksi ini sudah LUNAS. Pakaian dapat langsung diserahkan kepada pelanggan.
                    </div>
                @endif

                <div class="flex justify-end space-x-3 pt-3 border-t border-slate-100">
                    <button type="button" onclick="document.getElementById('modalPengambilan').classList.add('hidden')" class="px-5 py-3 bg-slate-200 rounded-2xl text-sm font-extrabold text-slate-700">Tutup</button>
                    <button type="submit" class="px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white rounded-2xl text-sm font-black shadow-lg">
                        Konfirmasi Serah Terima Pakaian
                    </button>
                </div>
            </form>
        @endif
    </div>
</div>

@push('scripts')
<script>
    function openModalTimbangUlang(id, nama, berat) {
        document.getElementById('timbangDetailId').value = id;
        document.getElementById('timbangNamaItem').value = nama;
        document.getElementById('timbangBeratBaru').value = berat;
        document.getElementById('modalTimbangUlang').classList.remove('hidden');
    }
    function closeModalTimbangUlang() {
        document.getElementById('modalTimbangUlang').classList.add('hidden');
    }
</script>
@endpush
@endsection
