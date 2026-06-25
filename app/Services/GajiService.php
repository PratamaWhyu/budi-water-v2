<?php

namespace App\Services;

use App\Models\Transaksi;
use App\Models\User;

class GajiService
{
    /**
     * Gaji produksi dihitung per karyawan yang ADA TRANSAKSI di tanggal tersebut.
     * Status active hanya menentukan apakah karyawan ini masih bisa dipakai sistem,
     * bukan penentu gaji harian.
     */
    public static function gajiProduksiHarian($tanggal = null): int
    {
        $tanggal = $tanggal ?? today();

        $produksiMasukHariIni = User::where('role', 'produksi')
            ->where('active', true)
            ->whereHas('transaksi', function ($q) use ($tanggal) {
                $q->whereDate('tanggal_transaksi', $tanggal);
            })
            ->get();

        return $produksiMasukHariIni->sum('gaji_harian');
    }

    public static function totalGajiKaryawanHarian($tanggal = null): array
    {
        $tanggal      = $tanggal ?? today();
        $komisi       = Transaksi::whereDate('tanggal_transaksi', $tanggal)->sum('total_komisi');
        $gajiProduksi = self::gajiProduksiHarian($tanggal);

        return [
            'komisi'        => $komisi,
            'gaji_produksi' => $gajiProduksi,
            'total'         => $komisi + $gajiProduksi,
        ];
    }

/**
 * Hitung total gaji produksi dalam rentang tanggal,
 * dihitung per hari unik dia ada transaksi.
 * Hanya berlaku jika status active = true.
 */
public static function gajiProduksiPeriode(int $userId, string $dari, string $sampai): array
{
    $user = User::find($userId);
    if (!$user || $user->role !== 'produksi' || !$user->active) {
        return ['hari_masuk' => 0, 'total_gaji_pokok' => 0];
    }

    $hariMasuk = Transaksi::where('user_id', $userId)
        ->whereDate('tanggal_transaksi', '>=', $dari)
        ->whereDate('tanggal_transaksi', '<=', $sampai)
        ->get()
        ->groupBy(fn($t) => \Carbon\Carbon::parse($t->tanggal_transaksi)->toDateString())
        ->count();

    return [
        'hari_masuk'       => $hariMasuk,
        'total_gaji_pokok' => $hariMasuk * $user->gaji_harian,
    ];
}

    /**
     * Hitung total gaji SEMUA produksi dalam rentang tanggal (untuk laporan owner).
     * Hanya karyawan produksi yang masih active dihitung.
     */
    public static function gajiProduksiPeriodeSemua(string $dari, string $sampai): int
    {
        $produksiList = User::where('role', 'produksi')
            ->where('active', true)
            ->get();

        $total = 0;

        foreach ($produksiList as $p) {
            $hariMasuk = Transaksi::where('user_id', $p->id)
                ->whereDate('tanggal_transaksi', '>=', $dari)
                ->whereDate('tanggal_transaksi', '<=', $sampai)
                ->get()
                ->groupBy(fn($t) => \Carbon\Carbon::parse($t->tanggal_transaksi)->toDateString())
                ->count();

            $total += $hariMasuk * $p->gaji_harian;
        }

        return $total;
    }
}