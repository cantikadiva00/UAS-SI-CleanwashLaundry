@extends('layouts.app')

@section('title', 'Pelacakan Status Laundry - CleanWash')

@section('content')
<div class="max-w-5xl mx-auto space-y-8">

    <!-- Search Hero Section (Spacious, Roomy Padding) -->
    <div class="bg-gradient-to-r from-sky-600 via-sky-700 to-indigo-800 rounded-3xl p-8 sm:p-12 text-white shadow-xl relative overflow-hidden">
        <div class="relative z-10 max-w-2xl space-y-3">
            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-extrabold bg-white/20 backdrop-blur-md">
                <i class="fa-solid fa-sparkles mr-2 text-amber-300"></i> Portal Pelacakan Mandiri Pelanggan
            </span>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight leading-tight">
                Lacak Pengerjaan Cucian Anda
            </h1>
            <p class="text-sky-100 text-sm sm:text-base leading-relaxed">
                Pantau proses laundry Anda secara langsung. Masukkan <strong class="text-white">Nomor Nota</strong> (contoh: <code class="bg-white/25 px-2 py-0.5 rounded font-mono text-white text-xs sm:text-sm">CW-202611-001</code>) atau <strong class="text-white">Nomor Handphone</strong> Anda di bawah ini:
            </p>

            <form action="{{ route('tracking.index') }}" method="GET" class="pt-4 flex flex-col sm:flex-row gap-3">
                <div class="relative flex-1">
                    <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 text-lg">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input type="text" name="q" value="{{ $search }}" required placeholder="Masukkan nomor nota atau no. telepon..."
                        class="w-full pl-12 pr-4 py-4 bg-white text-slate-800 rounded-2xl shadow-xl focus:outline-none focus:ring-4 focus:ring-sky-300 text-sm sm:text-base font-semibold">
                </div>
                <button type="submit" class="px-8 py-4 bg-amber-400 hover:bg-amber-300 text-slate-900 font-extrabold rounded-2xl shadow-xl hover:shadow-2xl transition text-sm sm:text-base flex items-center justify-center shrink-0 space-x-2">
                    <span>Lacak Sekarang</span>
                    <i class="fa-solid fa-arrow-right text-sm"></i>
                </button>
            </form>
        </div>

        <div class="absolute -right-8 -bottom-10 opacity-10 text-[220px] pointer-events-none">
            <i class="fa-solid fa-soap"></i>
        </div>
    </div>

    <!-- Hasil Pencarian -->
    @if($search)
        @if($hasil)
            <div class="bg-white rounded-3xl shadow-xl border border-slate-200/80 overflow-hidden space-y-0">
                
                <!-- Header Nota -->
                <div class="p-8 bg-slate-50 border-b border-slate-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-6">
                    <div class="space-y-1">
                        <div class="flex items-center space-x-3">
                            <span class="text-xs font-bold uppercase tracking-wider text-slate-400">Nomor Nota</span>
                            <span class="px-3 py-1 rounded-full text-xs sm:text-sm font-black bg-sky-100 text-sky-800 font-mono tracking-wider">{{ $hasil->nomor_nota }}</span>
                        </div>
                        <h2 class="text-2xl font-black text-slate-800 pt-1">{{ $hasil->pelanggan->nama }}</h2>
                        <p class="text-sm text-slate-500 font-medium">
                            <i class="fa-solid fa-phone mr-1.5 text-slate-400"></i> {{ $hasil->pelanggan->no_telp }} &bull; Diterima: <strong>{{ \Carbon\Carbon::parse($hasil->tanggal_terima)->isoFormat('dddd, D MMMM Y') }}</strong>
                        </p>
                    </div>

                    <div class="flex items-center space-x-4">
                        <!-- Status Laundry Pill -->
                        <div class="text-right space-y-1">
                            <div class="text-xs uppercase font-extrabold text-slate-400">Status Pengerjaan</div>
                            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs sm:text-sm font-extrabold
                                @if($hasil->status === 'SELESAI') bg-emerald-100 text-emerald-800
                                @elseif($hasil->status === 'DISETRIKA') bg-indigo-100 text-indigo-800
                                @elseif($hasil->status === 'DIKERINGKAN') bg-amber-100 text-amber-800
                                @elseif($hasil->status === 'DICUCI') bg-blue-100 text-blue-800
                                @else bg-slate-100 text-slate-800 @endif">
                                <i class="fa-solid fa-circle-dot mr-2 text-[10px] animate-pulse"></i> {{ $hasil->status }}
                            </span>
                        </div>

                        <!-- Status Pembayaran Pill -->
                        <div class="text-right pl-4 border-l border-slate-200 space-y-1">
                            <div class="text-xs uppercase font-extrabold text-slate-400">Pembayaran</div>
                            <span class="inline-flex items-center px-4 py-1.5 rounded-full text-xs sm:text-sm font-extrabold
                                @if($hasil->status_pembayaran === 'LUNAS') bg-emerald-100 text-emerald-800
                                @elseif($hasil->status_pembayaran === 'PIUTANG') bg-purple-100 text-purple-800
                                @else bg-rose-100 text-rose-800 @endif">
                                {{ $hasil->status_pembayaran }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Live Stepper Tahapan (DITERIMA -> DICUCI -> DIKERINGKAN -> DISETRIKA -> SELESAI) -->
                @php
                    $steps = ['DITERIMA', 'DICUCI', 'DIKERINGKAN', 'DISETRIKA', 'SELESAI'];
                    $currentIndex = array_search($hasil->status, $steps);
                    if ($currentIndex === false) $currentIndex = 0;
                @endphp
                <div class="p-8 sm:p-10 bg-white border-b border-slate-100">
                    <h3 class="text-xs sm:text-sm font-extrabold uppercase tracking-wider text-slate-400 mb-8 text-center sm:text-left">
                        <i class="fa-solid fa-timeline mr-2 text-sky-500"></i> Alur Tahapan Pengerjaan Cucian
                    </h3>
                    <div class="grid grid-cols-5 relative max-w-3xl mx-auto">
                        <div class="absolute top-6 left-0 right-0 h-1.5 bg-slate-100 -translate-y-1/2 -z-0"></div>
                        <div class="absolute top-6 left-0 h-1.5 bg-sky-500 -translate-y-1/2 -z-0 transition-all duration-700" style="width: {{ ($currentIndex / (count($steps) - 1)) * 100 }}%;"></div>

                        @foreach($steps as $idx => $step)
                            @php
                                $isCompleted = $idx <= $currentIndex;
                                $isCurrent = $idx === $currentIndex;
                            @endphp
                            <div class="flex flex-col items-center text-center relative z-10">
                                <div class="w-12 h-12 rounded-full flex items-center justify-center font-extrabold text-sm shadow-lg transition
                                    {{ $isCurrent ? 'bg-sky-600 text-white ring-8 ring-sky-100' : ($isCompleted ? 'bg-sky-500 text-white' : 'bg-slate-200 text-slate-400') }}">
                                    @if($isCompleted && !$isCurrent)
                                        <i class="fa-solid fa-check"></i>
                                    @else
                                        {{ $idx + 1 }}
                                    @endif
                                </div>
                                <span class="text-xs sm:text-sm font-extrabold mt-3 {{ $isCurrent ? 'text-sky-700' : ($isCompleted ? 'text-slate-700' : 'text-slate-400') }}">
                                    {{ $step }}
                                </span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Rincian Item Pakaian & Finansial (Spacious) -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-8 p-8 sm:p-10">
                    
                    <!-- Detail Cucian -->
                    <div class="space-y-4">
                        <h4 class="text-base font-extrabold text-slate-800 flex items-center">
                            <i class="fa-solid fa-layer-group text-sky-500 mr-2 text-lg"></i> Rincian Pakaian Terdaftar
                        </h4>
                        <div class="space-y-3">
                            @foreach($hasil->detailPakaian as $item)
                                <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200/80 text-sm space-y-1">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <div class="font-extrabold text-slate-800 text-base">{{ $item->nama_item }}</div>
                                            <div class="text-xs sm:text-sm text-slate-500 font-medium">
                                                Layanan: <strong class="text-slate-700">{{ $item->jenisLayanan->nama }}</strong>
                                                &bull;
                                                {{ $item->jenisLayanan->metode_hitung === 'BERAT' ? $item->berat_kg . ' Kg' : $item->jumlah . ' Pcs' }}
                                                @ Rp {{ number_format($item->harga_satuan_snapshot, 0, ',', '.') }}
                                            </div>
                                            @if($item->catatan_khusus)
                                                <div class="mt-2 text-xs text-amber-800 bg-amber-50 p-2 rounded-xl font-medium border border-amber-200/60">
                                                    <i class="fa-solid fa-circle-info mr-1 text-amber-600"></i> {{ $item->catatan_khusus }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="font-black text-slate-800 text-base text-right">
                                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <!-- Ringkasan Biaya & Pembayaran -->
                    <div class="space-y-4">
                        <h4 class="text-base font-extrabold text-slate-800 flex items-center">
                            <i class="fa-solid fa-receipt text-sky-500 mr-2 text-lg"></i> Rincian Biaya & Tagihan
                        </h4>
                        <div class="p-6 rounded-2xl bg-slate-50 border border-slate-200/80 text-sm space-y-3">
                            <div class="flex justify-between text-slate-600 font-medium">
                                <span>Total Tagihan Bruto:</span>
                                <span>Rp {{ number_format($hasil->total_harga_saat_transaksi, 0, ',', '.') }}</span>
                            </div>

                            @if($hasil->diskon_voucher > 0)
                                <div class="flex justify-between text-emerald-600 font-bold">
                                    <span>Voucher Diskon:</span>
                                    <span>- Rp {{ number_format($hasil->diskon_voucher, 0, ',', '.') }}</span>
                                </div>
                            @endif

                            <div class="flex justify-between text-slate-800 font-bold pt-2 border-t border-slate-200">
                                <span>Total Tagihan Bersih:</span>
                                <span class="text-base">Rp {{ number_format($hasil->total, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex justify-between text-blue-600 font-medium">
                                <span>Uang Muka (DP) Terbayar:</span>
                                <span>Rp {{ number_format($hasil->uang_muka, 0, ',', '.') }}</span>
                            </div>

                            <div class="flex justify-between text-lg font-black text-slate-900 pt-3 border-t border-slate-200">
                                <span>Sisa Tagihan:</span>
                                <span class="{{ $hasil->sisa_bayar > 0 ? 'text-rose-600' : 'text-emerald-600' }}">
                                    Rp {{ number_format($hasil->sisa_bayar, 0, ',', '.') }}
                                </span>
                            </div>
                        </div>

                        <!-- Info Kurir jika ada pengantaran -->
                        @if($hasil->detailPengantaran->count() > 0)
                            @php $dp = $hasil->detailPengantaran->first(); @endphp
                            <div class="p-4 rounded-2xl bg-sky-50 border border-sky-200 text-sm space-y-1">
                                <div class="font-extrabold text-sky-900 flex items-center">
                                    <i class="fa-solid fa-truck-fast mr-2 text-sky-600"></i> Pengantaran Kurir CleanWash
                                </div>
                                <div class="text-sky-800 text-xs sm:text-sm">
                                    Status: <strong class="uppercase text-sky-900">{{ $dp->pengantaran->status }}</strong> &bull; Kurir: <strong>{{ $dp->pengantaran->kurir->name }}</strong>
                                </div>
                                <div class="text-xs text-sky-700 mt-1">
                                    Alamat Pengantaran: {{ $dp->alamat_tujuan }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Riwayat Aktivitas & Catatan -->
                <div class="p-8 sm:p-10 bg-slate-50 border-t border-slate-200/80 space-y-4">
                    <h4 class="text-xs sm:text-sm font-extrabold uppercase tracking-wider text-slate-400">
                        <i class="fa-solid fa-clock-rotate-left mr-2"></i> Log Aktivitas & Perubahan Status
                    </h4>
                    <div class="space-y-3">
                        @foreach($hasil->riwayatStatus as $log)
                            <div class="flex items-start text-sm space-x-3 bg-white p-3.5 rounded-xl border border-slate-200/60 shadow-xs">
                                <div class="w-2.5 h-2.5 rounded-full bg-sky-500 mt-2 shrink-0"></div>
                                <div class="flex-1">
                                    <div class="flex justify-between items-center">
                                        <span class="font-extrabold text-slate-800">[{{ $log->status }}]</span>
                                        <span class="text-xs text-slate-400 font-semibold">{{ \Carbon\Carbon::parse($log->waktu_ubah)->isoFormat('D MMM Y, HH:mm') }} WIB</span>
                                    </div>
                                    <p class="text-slate-600 mt-0.5 text-xs sm:text-sm">{{ $log->catatan }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

            </div>
        @else
            <!-- Data Tidak Ditemukan -->
            <div class="bg-white rounded-3xl p-12 text-center shadow-lg border border-slate-200/80 space-y-4">
                <div class="w-20 h-20 bg-rose-50 text-rose-500 rounded-3xl flex items-center justify-center text-3xl mx-auto shadow-inner">
                    <i class="fa-solid fa-file-circle-xmark"></i>
                </div>
                <h3 class="text-xl font-extrabold text-slate-800">Nota Laundry Tidak Ditemukan</h3>
                <p class="text-sm text-slate-500 max-w-md mx-auto leading-relaxed">
                    Tidak ditemukan data dengan kata kunci "{{ $search }}". Pastikan nomor nota benar (contoh: <code class="font-mono text-slate-700 bg-slate-100 px-1.5 py-0.5 rounded">CW-202611-001</code>) atau nomor handphone telah terdaftar saat penyerahan pakaian.
                </p>
            </div>
        @endif
    @endif

</div>
@endsection
