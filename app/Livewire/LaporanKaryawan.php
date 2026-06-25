<?php

namespace App\Livewire;

use App\Models\Transaksi;
use App\Models\Talangan as TalanganModel;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Services\GajiService;

class LaporanKaryawan extends Component
{
    public $periodeTab    = 'harian';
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
        $userId = Auth::id();
        $user   = Auth::user();

        $transaksi = Transaksi::with('produk')
            ->where('user_id', $userId)
            ->whereDate('tanggal_transaksi', '>=', $dari)
            ->whereDate('tanggal_transaksi', '<=', $sampai)
            ->get();

        $talangan = TalanganModel::where('user_id', $userId)
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->sum('nominal');

        $totalOmzet  = $transaksi->sum('total_harga');
        $totalKomisi = $transaksi->sum('total_komisi');
        $setoran     = $totalOmzet - $totalKomisi - $talangan;

        // Gaji pokok dihitung per hari dia ADA TRANSAKSI (bukan status aktif current)
        $gajiPokok = 0;
        $hariAktif = 0;
        $isProduksi = $user->role === 'produksi';

        if ($isProduksi) {
            $hasilGaji  = GajiService::gajiProduksiPeriode($userId, $dari, $sampai);
            $hariAktif  = $hasilGaji['hari_masuk'];
            $gajiPokok  = $hasilGaji['total_gaji_pokok'];
        }

        $totalGaji = $totalKomisi + $gajiPokok;

        $perProduk = $transaksi->groupBy('produk.nama')->map(fn($items) => [
            'qty'    => $items->sum('qty'),
            'omzet'  => $items->sum('total_harga'),
            'komisi' => $items->sum('total_komisi'),
        ])->sortByDesc('omzet');

        $bulanList = collect(range(1, 12))->mapWithKeys(fn($m) => [
            $m => \Carbon\Carbon::create()->month($m)->translatedFormat('F')
        ]);

        return view('livewire.laporan-karyawan', [
            'totalOmzet'         => $totalOmzet,
            'totalKomisi'        => $totalKomisi,
            'totalTalangan'      => $talangan,
            'setoran'            => $setoran,
            'totalProdukTerjual' => $transaksi->sum('qty'),
            'perProduk'          => $perProduk,
            'gajiPokok'          => $gajiPokok,
            'totalGaji'          => $totalGaji,
            'hariAktif'          => $gajiPokok > 0 ? $hariAktif : 0,
            'isProduksi'         => $user->role === 'produksi',
            'bulanList'          => $bulanList,
            'tahunList'          => range(now()->year, now()->year - 2),
            'dari'               => $dari,
            'sampai'             => $sampai,
        ]);
    }
}