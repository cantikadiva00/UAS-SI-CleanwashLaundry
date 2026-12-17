@extends('layouts.app')

@section('title', 'Daftar Akun Petugas Baru - CleanWash Laundry')

@section('content')
<div class="max-w-xl mx-auto my-12">
    <div class="bg-white rounded-3xl shadow-2xl border border-slate-200/80 overflow-hidden">
        
        <!-- Header Banner -->
        <div class="bg-gradient-to-r from-sky-600 via-sky-700 to-indigo-700 p-8 text-white text-center relative overflow-hidden">
            <div class="w-20 h-20 bg-white/20 backdrop-blur-md rounded-2xl mx-auto flex items-center justify-center text-3xl shadow-inner mb-4">
                <i class="fa-solid fa-user-plus"></i>
            </div>
            <h2 class="text-3xl font-extrabold tracking-tight">Pendaftaran Akun Petugas</h2>
            <p class="text-sm text-sky-100 mt-2 max-w-sm mx-auto">
                Daftarkan akun staf baru CleanWash sesuai divisi dan peran operasional Anda.
            </p>
        </div>

        <div class="p-8 sm:p-10 space-y-6">
            <!-- Form Registrasi -->
            <form action="{{ route('register') }}" method="POST" class="space-y-6">
                @csrf

                <!-- Nama Lengkap -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700">Nama Lengkap Petugas</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 text-base">
                            <i class="fa-solid fa-user"></i>
                        </span>
                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Contoh: Azizah Rahma / Prasetya"
                            class="w-full pl-11 pr-4 py-3.5 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition">
                    </div>
                </div>

                <!-- Email & No Telp -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700">Alamat Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 text-base">
                                <i class="fa-solid fa-envelope"></i>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}" required placeholder="nama@cleanwash.com"
                                class="w-full pl-11 pr-4 py-3.5 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700">No. Handphone / WhatsApp</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 text-base">
                                <i class="fa-solid fa-phone"></i>
                            </span>
                            <input type="text" name="no_telp" value="{{ old('no_telp') }}" required placeholder="08xxxxxxxxxx"
                                class="w-full pl-11 pr-4 py-3.5 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition">
                        </div>
                    </div>
                </div>

                <!-- Peran (Role) -->
                <div class="space-y-2">
                    <label class="block text-sm font-bold text-slate-700">Pilih Peran Divisi (Role)</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 text-base">
                            <i class="fa-solid fa-id-badge"></i>
                        </span>
                        <select name="role" required class="w-full pl-11 pr-4 py-3.5 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition font-medium">
                            <option value="">-- Pilih Peran / Posisi Kerja --</option>
                            <option value="fo" {{ old('role') === 'fo' ? 'selected' : '' }}>Petugas Front Office (Kasir & Penerimaan Pakaian)</option>
                            <option value="produksi" {{ old('role') === 'produksi' ? 'selected' : '' }}>Petugas Produksi (Divisi Cuci, Kering, Setrika)</option>
                            <option value="kurir" {{ old('role') === 'kurir' ? 'selected' : '' }}>Kurir CleanWash (Antar - Jemput Laundry)</option>
                            <option value="admin" {{ old('role') === 'admin' ? 'selected' : '' }}>Admin / Manajer (Pengelola Tarif, Voucher & Laporan)</option>
                        </select>
                    </div>
                </div>

                <!-- Password & Konfirmasi Password -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 text-base">
                                <i class="fa-solid fa-lock"></i>
                            </span>
                            <input type="password" name="password" required minlength="6" placeholder="Minimal 6 karakter"
                                class="w-full pl-11 pr-4 py-3.5 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition">
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="block text-sm font-bold text-slate-700">Konfirmasi Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none text-slate-400 text-base">
                                <i class="fa-solid fa-shield-halved"></i>
                            </span>
                            <input type="password" name="password_confirmation" required minlength="6" placeholder="Ulangi password"
                                class="w-full pl-11 pr-4 py-3.5 text-sm bg-slate-50 border border-slate-200 rounded-2xl focus:ring-2 focus:ring-sky-500 focus:bg-white focus:outline-none transition">
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-4 px-6 bg-gradient-to-r from-sky-600 to-indigo-600 hover:from-sky-700 hover:to-indigo-700 text-white font-extrabold rounded-2xl shadow-lg hover:shadow-xl transition text-base flex items-center justify-center space-x-2">
                    <i class="fa-solid fa-user-check text-lg"></i>
                    <span>Daftarkan Akun & Masuk</span>
                </button>
            </form>

            <!-- Link Kembali ke Login -->
            <div class="pt-6 border-t border-slate-100 text-center space-y-2">
                <p class="text-sm text-slate-500">
                    Sudah memiliki akun petugas?
                    <a href="{{ route('login') }}" class="font-bold text-sky-600 hover:text-sky-700 hover:underline">
                        Masuk di Sini
                    </a>
                </p>
                <div>
                    <a href="{{ route('tracking.index') }}" class="text-xs font-semibold text-slate-400 hover:text-slate-600">
                        <i class="fa-solid fa-magnifying-glass mr-1"></i> Pelanggan ingin cek status cucian? Klik di sini
                    </a>
                </div>
            </div>

        </div>
    </div>
</div>
@endsection
