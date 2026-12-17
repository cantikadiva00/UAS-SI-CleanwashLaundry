@extends('layouts.app')

@section('title', 'Login Petugas - CleanWash Laundry')

@section('content')
<div class="max-w-xl mx-auto my-10">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden">
        
        <!-- Header Banner -->
        <div class="bg-gradient-to-r from-sky-600 via-sky-700 to-indigo-700 p-8 sm:p-10 text-white text-center relative overflow-hidden">
            <div class="w-20 h-20 bg-white/20 backdrop-blur-md rounded-2xl mx-auto flex items-center justify-center text-4xl shadow-inner mb-4">
                <i class="fa-solid fa-shirt"></i>
            </div>
            <h2 class="text-3xl font-extrabold tracking-tight">Clean<span class="text-sky-200">Wash</span> Laundry</h2>
            <p class="text-sm text-sky-100 mt-2 max-w-sm mx-auto">
                Sistem Informasi Pengelolaan Laundry Modern & Terintegrasi
            </p>
        </div>

        <div class="p-8 sm:p-10 space-y-8">
            
            <!-- Form Login Normal -->
            <form action="{{ route('login') }}" method="POST" class="space-y-6">
                @csrf
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700">Email Petugas</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 text-base">
                            <i class="fa-solid fa-envelope"></i>
                        </span>
                        <input type="email" name="email" value="{{ old('email', 'admin@cleanwash.com') }}" required placeholder="email@cleanwash.com"
                            class="w-full pl-11 pr-4 py-3.5 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition font-medium">
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex justify-between items-center">
                        <label class="block text-sm font-bold text-slate-700">Password</label>
                        <span class="text-xs text-slate-400 font-medium">Default: password</span>
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 text-base">
                            <i class="fa-solid fa-lock"></i>
                        </span>
                        <input type="password" name="password" value="password" required placeholder="Masukkan password"
                            class="w-full pl-11 pr-4 py-3.5 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition font-medium">
                    </div>
                </div>

                <button type="submit" class="w-full py-4 px-6 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-700 hover:to-indigo-700 text-white font-extrabold rounded-2xl shadow-lg hover:shadow-xl transition text-base flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-arrow-right-to-bracket text-lg"></i>
                    <span>Masuk ke Dashboard Sistem</span>
                </button>
            </form>

            <!-- 1-Click Demo Login Sesuai Aktor Permintaan User -->
            <div class="pt-6 border-t border-slate-100">
                <div class="flex items-center justify-center space-x-2 mb-4">
                    <span class="w-2 h-2 rounded-full bg-amber-400 animate-ping"></span>
                    <h3 class="text-xs font-extrabold tracking-wider text-slate-500 uppercase">
                        ⚡ LOGIN CEPAT 1-KLIK (PERAN AKTOR):
                    </h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                    @foreach($users as $u)
                        <form action="{{ route('switch.role') }}" method="POST">
                            @csrf
                            <input type="hidden" name="user_id" value="{{ $u->id }}">
                            <button type="submit" class="w-full text-left p-4 rounded-2xl border border-slate-200 hover:border-sky-300 hover:bg-sky-50/60 hover:shadow-md transition-all group flex items-center justify-between bg-white">
                                <div class="space-y-1">
                                    <div class="text-sm font-bold text-slate-800 group-hover:text-sky-700 transition">
                                        {{ $u->name }}
                                    </div>
                                    <div class="text-xs uppercase font-extrabold tracking-wider
                                        @if($u->role === 'admin') text-purple-600
                                        @elseif($u->role === 'fo') text-sky-600
                                        @elseif($u->role === 'produksi') text-amber-600
                                        @elseif($u->role === 'kurir') text-emerald-600
                                        @endif">
                                        {{ strtoupper($u->role) }}
                                    </div>
                                </div>
                                <div class="w-8 h-8 rounded-xl bg-slate-50 group-hover:bg-sky-100 flex items-center justify-center transition">
                                    <i class="fa-solid fa-arrow-right text-xs text-slate-400 group-hover:text-sky-600 group-hover:translate-x-0.5 transition"></i>
                                </div>
                            </button>
                        </form>
                    @endforeach
                </div>
            </div>

            <!-- Opsi Registrasi Akun & Pelacakan Publik -->
            <div class="pt-6 border-t border-slate-100 flex flex-col sm:flex-row items-center justify-between text-sm text-slate-500 gap-3">
                <div class="flex items-center space-x-1.5">
                    <span>Petugas baru?</span>
                    <a href="{{ route('register') }}" class="font-extrabold text-sky-600 hover:text-sky-700 hover:underline">
                        Daftar Akun Petugas
                    </a>
                </div>

                <div>
                    <a href="{{ route('tracking.index') }}" class="font-semibold text-slate-600 hover:text-sky-600 flex items-center">
                        <i class="fa-solid fa-magnifying-glass mr-1.5 text-xs text-sky-500"></i> Lacak Nota Pelanggan
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
