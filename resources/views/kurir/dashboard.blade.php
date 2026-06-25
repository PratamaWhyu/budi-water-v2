@extends('layouts.kurir')
@section('title', 'Dashboard')
@section('subtitle', 'Ringkasan aktivitas hari ini')
@section('content')

@php
    $today = today();
    $userId = Auth::id();
    $omzet = \App\Models\Transaksi::where('user_id', $userId)->whereDate('tanggal_transaksi', $today)->sum('total_harga');
    $komisi = \App\Models\Transaksi::where('user_id', $userId)->whereDate('tanggal_transaksi', $today)->sum('total_komisi');
    $talangan = \App\Models\Talangan::where('user_id', $userId)->whereDate('tanggal', $today)->sum('nominal');
    $setoran = $omzet - $komisi - $talangan;
    $transaksi = \App\Models\Transaksi::with('produk')->where('user_id', $userId)->whereDate('tanggal_transaksi', $today)->latest()->get();
    $talanganHariIni = \App\Models\Talangan::where('user_id', $userId)->whereDate('tanggal', $today)->latest()->get();
    $produkTerjual = $transaksi->groupBy('produk.nama');
@endphp

{{-- Kartu Statistik --}}
<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <p class="text-xs font-medium text-slate-500 mb-2">Omzet Hari Ini</p>
        <p class="text-xl font-bold text-slate-800">Rp {{ number_format($omzet, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <p class="text-xs font-medium text-slate-500 mb-2">Komisi Hari Ini</p>
        <p class="text-xl font-bold text-emerald-600">Rp {{ number_format($komisi, 0, ',', '.') }}</p>
    </div>
    <div class="bg-white rounded-2xl p-5 border border-slate-200 shadow-sm">
        <p class="text-xs font-medium text-slate-500 mb-2">Total Talangan</p>
        <p class="text-xl font-bold text-amber-600">Rp {{ number_format($talangan, 0, ',', '.') }}</p>
    </div>
    <div class="bg-gradient-to-br from-emerald-500 to-emerald-600 rounded-2xl p-5 shadow-md">
        <p class="text-xs font-medium text-emerald-100 mb-2">Jumlah Setoran</p>
        <p class="text-xl font-bold text-white">Rp {{ number_format($setoran, 0, ',', '.') }}</p>
    </div>
</div>

{{-- Rumus Setoran --}}
<div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 mb-6">
    <p class="text-xs font-semibold text-blue-700 mb-2">Rumus Setoran</p>
    <div class="flex items-center gap-2 flex-wrap text-sm font-medium text-slate-700">
        <span class="bg-white px-3 py-1 rounded-lg border border-slate-200">Rp {{ number_format($omzet, 0, ',', '.') }}</span>
        <span class="text-slate-400">−</span>
        <span class="bg-white px-3 py-1 rounded-lg border border-slate-200">Rp {{ number_format($komisi, 0, ',', '.') }}</span>
        <span class="text-slate-400">−</span>
        <span class="bg-white px-3 py-1 rounded-lg border border-slate-200">Rp {{ number_format($talangan, 0, ',', '.') }}</span>
        <span class="text-slate-400">=</span>
        <span class="bg-emerald-600 text-white px-3 py-1 rounded-lg font-semibold">Rp {{ number_format($setoran, 0, ',', '.') }}</span>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
    {{-- Produk Terjual --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
        <h3 class="text-sm font-semibold text-slate-700 mb-3">Produk Terjual</h3>
        @if($produkTerjual->isEmpty())
            <p class="text-xs text-slate-400 text-center py-4">Belum ada penjualan</p>
        @else
            <div class="space-y-2">
                @foreach($produkTerjual as $nama => $items)
                    <div class="flex justify-between items-center py-1.5 border-b border-slate-50">
                        <span class="text-xs text-slate-600">{{ $nama }}</span>
                        <span class="text-xs font-semibold text-slate-800">{{ $items->sum('qty') }} unit</span>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- Talangan & Transaksi --}}
    <div class="lg:col-span-2 space-y-5">
        {{-- Talangan Hari Ini --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-slate-700 mb-3">Talangan Hari Ini</h3>
            @if($talanganHariIni->isEmpty())
                <p class="text-xs text-slate-400">Tidak ada talangan hari ini</p>
            @else
                <div class="space-y-2">
                    @foreach($talanganHariIni as $t)
                        <div class="flex justify-between items-center py-1.5 border-b border-slate-50">
                            <span class="text-xs text-slate-600">{{ $t->keterangan }}</span>
                            <span class="text-xs font-semibold text-amber-600">Rp {{ number_format($t->nominal, 0, ',', '.') }}</span>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        {{-- Transaksi Terbaru --}}
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-slate-700 mb-3">Transaksi Terbaru</h3>
            @if($transaksi->isEmpty())
                <p class="text-xs text-slate-400">Belum ada transaksi hari ini</p>
            @else
                <div class="space-y-2">
                    @foreach($transaksi->take(5) as $t)
                        <div class="flex justify-between items-center py-1.5 border-b border-slate-50">
                            <div>
                                <span class="text-xs font-medium text-slate-700">{{ $t->produk->nama }}</span>
                                <span class="text-xs text-slate-400 ml-1">×{{ $t->qty }}</span>
                            </div>
                            <div class="text-right">
                                <p class="text-xs font-semibold text-slate-800">Rp {{ number_format($t->total_harga, 0, ',', '.') }}</p>
                                <p class="text-xs text-slate-400">{{ \Carbon\Carbon::parse($t->tanggal_transaksi)->format('H:i') }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</div>

@endsection