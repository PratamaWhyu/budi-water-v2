<?php

namespace App\Livewire;

use App\Models\Transaksi;
use App\Models\Pengeluaran;
use Livewire\Component;
use App\Services\GajiService;
use App\Models\User;


class LaporanOwner extends Component
{
    public $periodeTab   = 'harian';
    public $filterTanggal = '';
    public $filterMinggu  = '';
    public $filterBulan   = '';
    public $filterTahun   = '';

    public function mount()
    {
        $this->filterTanggal = today()->toDateString();
        $this->filterMinggu  = now()->format('Y-\WW');
        $this->filterBulan   = now()->month;
        $this->filterTahun   = now()->year;
    }

    private function getRentang()
    {
        if ($this->periodeTab === 'harian') {
            return [$this->filterTanggal, $this->filterTanggal];
        } elseif ($this->periodeTab === 'mingguan') {
            $minggu = \Carbon\Carbon::now()->setISODate(
                explode('-W', $this->filterMinggu)[0],
                explode('-W', $this->filterMinggu)[1]
            );
            return [$minggu->startOfWeek()->toDateString(), $minggu->copy()->endOfWeek()->toDateString()];
        } else {
            $awal  = \Carbon\Carbon::create($this->filterTahun, $this->filterBulan, 1)->startOfMonth();
            $akhir = $awal->copy()->endOfMonth();
            return [$awal->toDateString(), $akhir->toDateString()];
        }
    }

    public function render()
{
    [$dari, $sampai] = $this->getRentang();

    $transaksi = Transaksi::with(['produk', 'user'])
        ->whereDate('tanggal_transaksi', '>=', $dari)
        ->whereDate('tanggal_transaksi', '<=', $sampai)
        ->get();

    $pengeluaran = Pengeluaran::whereDate('tanggal', '>=', $dari)
        ->whereDate('tanggal', '<=', $sampai)
        ->sum('nominal');

    $totalPemasukan     = $transaksi->sum('total_harga');
    $totalKomisi        = $transaksi->sum('total_komisi');
    $totalProdukTerjual = $transaksi->sum('qty');

    // Hitung gaji produksi berdasarkan jumlah hari dalam periode
    // hanya karyawan produksi yang aktif
    $gajiProduksi = GajiService::gajiProduksiPeriodeSemua($dari, $sampai);
    


    $totalGajiKaryawan = $totalKomisi + $gajiProduksi;
    $labaBersih        = $totalPemasukan - $pengeluaran - $totalGajiKaryawan;

    $perProduk = $transaksi->groupBy('produk.nama')->map(fn($items) => [
        'qty'   => $items->sum('qty'),
        'omzet' => $items->sum('total_harga'),
    ])->sortByDesc('omzet');

    $perKaryawan = $transaksi->groupBy('user.name')->map(fn($items) => [
        'qty'    => $items->sum('qty'),
        'omzet'  => $items->sum('total_harga'),
        'komisi' => $items->sum('total_komisi'),
    ])->sortByDesc('omzet');

    $bulanList = collect(range(1, 12))->mapWithKeys(fn($m) => [
        $m => \Carbon\Carbon::create()->month($m)->translatedFormat('F')
    ]);

    return view('livewire.laporan-owner', [
        'totalPemasukan'     => $totalPemasukan,
        'totalPengeluaran'   => $pengeluaran,
        'totalKomisi'        => $totalKomisi,
        'gajiProduksi'       => $gajiProduksi,
        'totalGajiKaryawan'  => $totalGajiKaryawan,
        'labaBersih'         => $labaBersih,
        'totalProdukTerjual' => $totalProdukTerjual,
        'perProduk'          => $perProduk,
        'perKaryawan'        => $perKaryawan,
        'bulanList'          => $bulanList,
        'tahunList'          => range(now()->year, now()->year - 2),
        'dari'               => $dari,
        'sampai'             => $sampai,
    ]);
}
}