@extends('layouts.app')

@section('title', 'Dashboard - CleanWash Laundry')

@section('content')
<div class="space-y-8">

    <!-- Welcome Banner with Role Indicator -->
    <div class="bg-gradient-to-r from-sky-600 via-sky-700 to-indigo-800 rounded-3xl p-8 sm:p-10 text-white shadow-xl shadow-sky-900/10 flex flex-col lg:flex-row lg:items-center justify-between gap-6 relative overflow-hidden">
        <div class="relative z-10 max-w-2xl space-y-2">
            <div class="inline-flex items-center px-3.5 py-1 rounded-full text-xs font-extrabold bg-white/20 backdrop-blur-md">
                <i class="fa-solid fa-sparkles mr-2 text-amber-300"></i> Sistem Laundry CleanWash &bull; Kediri
            </div>
            <h1 class="text-3xl sm:text-4xl font-black tracking-tight leading-tight">
                Selamat Datang, {{ $user->name }}!
            </h1>
            <p class="text-sky-100 text-sm sm:text-base leading-relaxed">
                Anda saat ini aktif sebagai <span class="font-extrabold uppercase tracking-wider bg-white/20 px-2.5 py-0.5 rounded-lg text-white">{{ $user->role }}</span>. Seluruh data transaksi, antrean cucian, jadwal kurir, dan rekapitulasi dapat dipantau di sini.
            </p>
        </div>

        <!-- Quick Action Buttons -->
        <div class="relative z-10 flex flex-wrap items-center gap-3">
            @if($user->role === 'admin' || $user->role === 'fo')
                <a href="{{ route('fo.transaksi.create') }}" class="px-5 py-3.5 bg-amber-400 hover:bg-amber-300 text-slate-900 font-extrabold rounded-2xl shadow-lg hover:shadow-xl text-sm flex items-center transition">
                    <i class="fa-solid fa-plus-circle mr-2 text-base"></i> Transaksi Baru (Kasir)
                </a>
            @endif

            @if($user->role === 'admin' || $user->role === 'produksi')
                <a href="{{ route('produksi.index') }}" class="px-5 py-3.5 bg-white/15 hover:bg-white/25 text-white font-extrabold rounded-2xl border border-white/25 text-sm flex items-center transition backdrop-blur-sm">
                    <i class="fa-solid fa-soap mr-2 text-base"></i> Antrean Cuci
                </a>
            @endif

            @if($user->role === 'admin' || $user->role === 'kurir')
                <a href="{{ route('kurir.index') }}" class="px-5 py-3.5 bg-white/15 hover:bg-white/25 text-white font-extrabold rounded-2xl border border-white/25 text-sm flex items-center transition backdrop-blur-sm">
                    <i class="fa-solid fa-truck-fast mr-2 text-base"></i> Tugas Kurir
                </a>
            @endif
        </div>

        <div class="absolute -right-6 -bottom-10 opacity-10 text-[180px] pointer-events-none">
            <i class="fa-solid fa-shirt"></i>
        </div>
    </div>

    <!-- Stat Metric Cards (Spacious, Roomy Padding) -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- Total Transaksi -->
        <div class="bg-white p-7 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition flex items-center space-x-5">
            <div class="w-16 h-16 rounded-2xl bg-sky-50 text-sky-600 flex items-center justify-center text-2xl shrink-0 ring-1 ring-sky-100">
                <i class="fa-solid fa-receipt"></i>
            </div>
            <div>
                <div class="text-3xl font-black text-slate-800 leading-none">{{ $stats['total_transaksi'] }}</div>
                <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-1.5">Total Nota Terbit</div>
            </div>
        </div>

        <!-- Sedang Diproses -->
        <div class="bg-white p-7 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition flex items-center space-x-5">
            <div class="w-16 h-16 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-2xl shrink-0 ring-1 ring-amber-100">
                <i class="fa-solid fa-arrows-rotate fa-spin"></i>
            </div>
            <div>
                <div class="text-3xl font-black text-amber-600 leading-none">{{ $stats['transaksi_proses'] }}</div>
                <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-1.5">Sedang Diproses</div>
            </div>
        </div>

        <!-- Selesai Siap Diambil -->
        <div class="bg-white p-7 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition flex items-center space-x-5">
            <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl shrink-0 ring-1 ring-emerald-100">
                <i class="fa-solid fa-circle-check"></i>
            </div>
            <div>
                <div class="text-3xl font-black text-emerald-600 leading-none">{{ $stats['transaksi_selesai'] }}</div>
                <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-1.5">Cucian Selesai</div>
            </div>
        </div>

        <!-- Piutang Berizin -->
        <div class="bg-white p-7 rounded-3xl border border-slate-200/80 shadow-sm hover:shadow-md transition flex items-center space-x-5">
            <div class="w-16 h-16 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center text-2xl shrink-0 ring-1 ring-purple-100">
                <i class="fa-solid fa-hand-holding-dollar"></i>
            </div>
            <div>
                <div class="text-2xl font-black text-purple-700 leading-none">Rp {{ number_format($stats['piutang'], 0, ',', '.') }}</div>
                <div class="text-xs font-bold text-slate-400 uppercase tracking-wider mt-1.5">Total Piutang Tempo</div>
            </div>
        </div>

    </div>

    <!-- Dua Kolom: Transaksi Terbaru & Jadwal Kurir -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <!-- Transaksi Terbaru (2 Kolom) -->
        <div class="lg:col-span-2 bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
            <div class="p-6 sm:p-7 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-slate-800 text-lg">Aktivitas Transaksi Terbaru</h3>
                    <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Monitoring pengerjaan nota dan status pembayaran kasir</p>
                </div>
                <a href="{{ route('fo.transaksi.index') }}" class="text-xs sm:text-sm font-extrabold text-sky-600 hover:text-sky-700 flex items-center">
                    Lihat Semua <i class="fa-solid fa-arrow-right ml-1.5"></i>
                </a>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse($transaksiTerbaru as $trx)
                    <div class="p-5 hover:bg-slate-50/80 transition flex items-center justify-between gap-4">
                        <div class="flex items-center space-x-4">
                            <div class="w-12 h-12 rounded-2xl bg-slate-100 flex items-center justify-center text-slate-600 font-mono text-sm font-extrabold shrink-0">
                                <i class="fa-solid fa-file-invoice"></i>
                            </div>
                            <div>
                                <a href="{{ route('fo.transaksi.show', $trx->id) }}" class="font-extrabold text-base text-slate-800 hover:text-sky-600 font-mono transition">
                                    {{ $trx->nomor_nota }}
                                </a>
                                <div class="text-xs sm:text-sm text-slate-500 font-medium mt-0.5">
                                    {{ $trx->pelanggan->nama }} &bull; <strong class="text-slate-700">Rp {{ number_format($trx->total, 0, ',', '.') }}</strong>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center space-x-3">
                            <!-- Status Laundry -->
                            <span class="px-3 py-1.5 rounded-full text-xs font-extrabold
                                @if($trx->status === 'SELESAI') bg-emerald-100 text-emerald-800
                                @elseif($trx->status === 'DISETRIKA') bg-indigo-100 text-indigo-800
                                @elseif($trx->status === 'DIKERINGKAN') bg-amber-100 text-amber-800
                                @elseif($trx->status === 'DICUCI') bg-blue-100 text-blue-800
                                @else bg-slate-100 text-slate-700 @endif">
                                {{ $trx->status }}
                            </span>

                            <!-- Status Pembayaran -->
                            <span class="px-3 py-1.5 rounded-full text-xs font-extrabold
                                @if($trx->status_pembayaran === 'LUNAS') bg-emerald-50 text-emerald-700 border border-emerald-200
                                @elseif($trx->status_pembayaran === 'PIUTANG') bg-purple-50 text-purple-700 border border-purple-200
                                @else bg-rose-50 text-rose-700 border border-rose-200 @endif">
                                {{ $trx->status_pembayaran }}
                            </span>
                        </div>
                    </div>
                @empty
                    <div class="p-10 text-center text-sm text-slate-400">Belum ada transaksi laundry.</div>
                @endforelse
            </div>
            
            <div class="p-4 bg-slate-50/50 border-t border-slate-100 text-center">
                <span class="text-xs text-slate-400 font-semibold">CleanWash Management &bull; Nota otomatis terverifikasi</span>
            </div>
        </div>

        <!-- Pengantaran Kurir Hari Ini (1 Kolom) -->
        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm overflow-hidden flex flex-col justify-between">
            <div class="p-6 sm:p-7 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="font-extrabold text-slate-800 text-lg">Jadwal Antar Kurir</h3>
                    <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Rute pengantaran paket hari ini</p>
                </div>
                <a href="{{ route('kurir.index') }}" class="text-xs sm:text-sm font-extrabold text-sky-600 hover:text-sky-700 flex items-center">
                    Buka Kurir <i class="fa-solid fa-arrow-right ml-1.5"></i>
                </a>
            </div>

            <div class="p-5 flex-1 space-y-3.5">
                @forelse($pengantaranHariIni as $antar)
                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200 text-xs sm:text-sm space-y-1.5">
                        <div class="flex justify-between items-center">
                            <span class="font-extrabold text-slate-800 flex items-center">
                                <i class="fa-solid fa-motorcycle mr-2 text-sky-500"></i> {{ $antar->kurir->name }}
                            </span>
                            <span class="px-2.5 py-1 rounded-full text-xs font-bold
                                @if($antar->status === 'DITERIMA') bg-emerald-100 text-emerald-800
                                @elseif($antar->status === 'GAGAL') bg-rose-100 text-rose-800
                                @elseif($antar->status === 'DALAM_PERJALANAN') bg-amber-100 text-amber-800
                                @else bg-slate-200 text-slate-700 @endif">
                                {{ $antar->status }}
                            </span>
                        </div>
                        <div class="text-xs text-slate-500">
                            {{ $antar->detailPengantaran->count() }} titik tujuan &bull; Pukul {{ \Carbon\Carbon::parse($antar->tanggal_jadwal)->format('H:i') }} WIB
                        </div>
                    </div>
                @empty
                    <div class="text-center py-12 text-sm text-slate-400">
                        <i class="fa-solid fa-box-open text-3xl mb-2 text-slate-300 block"></i>
                        Tidak ada pengantaran hari ini.
                    </div>
                @endforelse
            </div>

            <div class="p-4 bg-slate-50/50 border-t border-slate-100 text-center">
                <a href="{{ route('kurir.index') }}" class="text-xs font-bold text-sky-600 hover:underline">
                    + Buat Penugasan Rute Baru
                </a>
            </div>
        </div>

    </div>

</div>
@endsection
