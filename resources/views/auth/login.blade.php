<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — Budi Water</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gradient-to-br from-blue-50 via-white to-green-50 flex items-center justify-center p-4">

<div class="w-full max-w-md">
    {{-- Logo --}}
    <div class="text-center mb-8">
        <div class="inline-flex items-center justify-center w-20 h-20 bg-gradient-to-br from-blue-600 to-blue-700 rounded-3xl shadow-lg mb-4">
            <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
            </svg>
        </div>
        <h1 class="text-3xl font-bold text-slate-800">Budi Water</h1>
        <p class="text-slate-500 text-sm mt-1">Sistem Informasi Manajemen Keuangan</p>
    </div>

    {{-- Card Login --}}
    <div class="bg-white rounded-2xl shadow-xl border border-slate-100 p-8">
        <h2 class="text-lg font-semibold text-slate-700 mb-1">Selamat Datang</h2>
        <p class="text-slate-400 text-sm mb-6">Masuk untuk melanjutkan</p>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-600 text-sm rounded-xl px-4 py-3 mb-5 flex items-center gap-2">
                <svg class="w-4 h-4 flex-shrink-0" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                </svg>
                {{ $errors->first() }}
            </div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-sm font-medium text-slate-600 mb-2">Username</label>
                <input type="text" name="username" value="{{ old('username') }}" autofocus
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    placeholder="Masukkan username">
            </div>
            <div class="mb-6">
                <label class="block text-sm font-medium text-slate-600 mb-2">Password</label>
                <input type="password" name="password"
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition"
                    placeholder="Masukkan password">
            </div>
            <button type="submit"
                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 rounded-xl text-sm transition-all shadow-md hover:shadow-lg">
                Masuk
            </button>
        </form>
    </div>

    {{-- Info Akses --}}
    <div class="mt-6 bg-white rounded-2xl border border-slate-100 shadow p-5">
        <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider mb-3">Hak Akses Pengguna</p>
        <div class="space-y-2">
            <div class="flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-blue-500 flex-shrink-0"></span>
                <span class="text-xs text-slate-600"><span class="font-medium">Owner</span> — Laporan, produk, karyawan, bagi hasil, pengeluaran</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-green-500 flex-shrink-0"></span>
                <span class="text-xs text-slate-600"><span class="font-medium">Kurir</span> — Input penjualan, talangan, laporan gaji</span>
            </div>
            <div class="flex items-center gap-3">
                <span class="w-2 h-2 rounded-full bg-emerald-500 flex-shrink-0"></span>
                <span class="text-xs text-slate-600"><span class="font-medium">Produksi</span> — Input penjualan, talangan, laporan gaji</span>
            </div>
        </div>
    </div>

    <p class="text-center text-xs text-slate-400 mt-5">© {{ date('Y') }} Budi Water. All rights reserved.</p>
</div>

</body>
</html>