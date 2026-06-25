@extends('layouts.owner')
@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan keuangan hari ini')
@section('content')

@php
    use App\Services\GajiService;

    $today       = today();
    $pemasukan   = \App\Models\Transaksi::whereDate('tanggal_transaksi', $today)->sum('total_harga');
    $pengeluaran = \App\Models\Pengeluaran::whereDate('tanggal', $today)->sum('nominal');
    $gajiData    = GajiService::totalGajiKaryawanHarian($today);
    $totalGaji   = $gajiData['total'];
    $laba        = $pemasukan - $pengeluaran - $totalGaji;

    $transaksiHariIni = \App\Models\Transaksi::with(['user','produk'])
        ->whereDate('tanggal_transaksi', $today)->latest()->get();
    $produkTerjual = \App\Models\Transaksi::with('produk')
        ->whereDate('tanggal_transaksi', $today)
        ->get()->groupBy('produk.nama');
@endphp

{{-- Kartu Statistik --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-5 mb-6">
    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm font-medium text-slate-500">Pemasukan</p>
            <div class="w-10 h-10 bg-blue-50 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12"/></svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-slate-800">Rp {{ number_format($pemasukan, 0, ',', '.') }}</p>
        <p class="text-xs text-slate-400 mt-1">Total penjualan hari ini</p>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm font-medium text-slate-500">Pengeluaran</p>
            <div class="w-10 h-10 bg-red-50 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"/></svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-slate-800">Rp {{ number_format($pengeluaran, 0, ',', '.') }}</p>
        <p class="text-xs text-slate-400 mt-1">Total pengeluaran hari ini</p>
    </div>

    <div class="bg-white rounded-2xl p-6 border border-slate-200 shadow-sm">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm font-medium text-slate-500">Gaji Karyawan</p>
            <div class="w-10 h-10 bg-emerald-50 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-emerald-600">Rp {{ number_format($totalGaji, 0, ',', '.') }}</p>
        <div class="mt-2 space-y-1">
            <p class="text-xs text-slate-400">Komisi: Rp {{ number_format($gajiData['komisi'], 0, ',', '.') }}</p>
            <p class="text-xs text-slate-400">Gaji Produksi: Rp {{ number_format($gajiData['gaji_produksi'], 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="bg-gradient-to-br from-blue-600 to-blue-700 rounded-2xl p-6 shadow-md">
        <div class="flex items-center justify-between mb-4">
            <p class="text-sm font-medium text-blue-100">Laba Bersih</p>
            <div class="w-10 h-10 bg-white/20 rounded-xl flex items-center justify-center">
                <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
        </div>
        <p class="text-2xl font-bold text-white">Rp {{ number_format($laba, 0, ',', '.') }}</p>
        <p class="text-xs text-blue-200 mt-1">Pemasukan − Pengeluaran − Gaji Karyawan</p>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    {{-- Produk Terjual --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h3 class="text-sm font-semibold text-slate-700 mb-4">Produk Terjual Hari Ini</h3>
        @if($produkTerjual->isEmpty())
            <p class="text-xs text-slate-400 text-center py-4">Belum ada penjualan hari ini</p>
        @else
            <div class="space-y-3">
                @foreach($produkTerjual as $nama => $items)
                    <div class="flex items-center justify-between">
                        <span class="text-sm text-slate-600">{{ $nama }}</span>
                        <div class="text-right">
                            <span class="text-sm font-semibold text-slate-800">{{ $items->sum('qty') }} unit</span>
                            <p class="text-xs text-slate-400">Rp {{ number_format($items->sum('total_harga'), 0, ',', '.') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Transaksi Terbaru --}}
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 shadow-sm p-6">
        <h3 class="text-sm font-semibold text-slate-700 mb-4">Transaksi Terbaru</h3>
        @if($transaksiHariIni->isEmpty())
            <p class="text-xs text-slate-400 text-center py-4">Belum ada transaksi hari ini</p>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="text-xs text-slate-400 border-b border-slate-100">
                            <th class="text-left py-2 font-medium">Waktu</th>
                            <th class="text-left py-2 font-medium">Karyawan</th>
                            <th class="text-left py-2 font-medium">Produk</th>
                            <th class="text-right py-2 font-medium">Total</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @foreach($transaksiHariIni->take(10) as $t)
                            <tr>
                                <td class="py-2.5 text-slate-500 text-xs">{{ \Carbon\Carbon::parse($t->tanggal_transaksi)->format('H:i') }}</td>
                                <td class="py-2.5 text-slate-700">{{ $t->user->name }}</td>
                                <td class="py-2.5 text-slate-600">{{ $t->produk->nama }} ×{{ $t->qty }}</td>
                                <td class="py-2.5 text-right font-semibold text-slate-800">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@endsection