<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Livewire\Livewire;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Livewire::component('input-penjualan', \App\Livewire\InputPenjualan::class);
        Livewire::component('manajemen-produk', \App\Livewire\ManajemenProduk::class);
        Livewire::component('manajemen-karyawan', \App\Livewire\ManajemenKaryawan::class);
        Livewire::component('pengeluaran',        \App\Livewire\Pengeluaran::class);
        Livewire::component('talangan',           \App\Livewire\Talangan::class);
        Livewire::component('bagi-hasil',         \App\Livewire\BagiHasil::class);
        Livewire::component('laporan-owner',      \App\Livewire\LaporanOwner::class);
        Livewire::component('laporan-karyawan',   \App\Livewire\LaporanKaryawan::class);

    }   
}