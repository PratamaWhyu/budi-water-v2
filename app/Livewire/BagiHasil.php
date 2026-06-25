<?php

namespace App\Livewire;

use App\Models\Transaksi;
use App\Models\Talangan as TalanganModel;
use App\Models\User;
use Livewire\Component;

class BagiHasil extends Component
{
    public $filterBulan  = '';
    public $filterTahun  = '';
    public $detailUserId = null;
    public $bonusList    = [];
    public $successMsg   = '';
    public $periodeTab = 'bulanan';
    public $detailTab = 'penjualan'; 

    // Gaji pokok produksi
    const GAJI_PRODUKSI = 150000;

    public function mount()
    {
        $this->filterBulan = now()->month;
        $this->filterTahun = now()->year;
    }

    public function lihatDetail($userId)
    {
        $this->detailUserId = $userId;
        $this->detailTab    = 'penjualan';

    }

    public function tutupDetail()
    {
        $this->detailUserId = null;
    }

    public function simpanBonus($userId)
    {
        $bonus = $this->bonusList[$userId] ?? 0;
        // Simpan ke session untuk preview (tidak ke DB)
        $this->successMsg = 'Bonus Rp ' . number_format($bonus, 0, ',', '.') . ' ditambahkan.';
    }
    private function getDetailTalangan($userId)
    {
        $query = TalanganModel::where('user_id', $userId);

        if ($this->periodeTab === 'harian') {
            $query->whereDate('tanggal', today());
        } elseif ($this->periodeTab === 'mingguan') {
            $query->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()]);
        } else {
            $query->whereMonth('tanggal', $this->filterBulan)
                ->whereYear('tanggal', $this->filterTahun);
        }

        return $query->orderBy('tanggal', 'desc')->get();
    }

    private function getDataKaryawan()
    {
        $karyawan = User::where('role', '!=', 'owner')
            ->where('active', true)
            ->get();

        return $karyawan->map(function ($user) {
            $transQuery   = Transaksi::where('user_id', $user->id);
            $talanganQuery = TalanganModel::where('user_id', $user->id);

            if ($this->periodeTab === 'harian') {
                $transQuery->whereDate('tanggal_transaksi', today());
                $talanganQuery->whereDate('tanggal', today());
            } elseif ($this->periodeTab === 'mingguan') {
                $transQuery->whereBetween('tanggal_transaksi', [now()->startOfWeek(), now()->endOfWeek()]);
                $talanganQuery->whereBetween('tanggal', [now()->startOfWeek(), now()->endOfWeek()]);
            } else {
                $transQuery->whereMonth('tanggal_transaksi', $this->filterBulan)
                        ->whereYear('tanggal_transaksi', $this->filterTahun);
                $talanganQuery->whereMonth('tanggal', $this->filterBulan)
                            ->whereYear('tanggal', $this->filterTahun);
            }

            $transaksi   = $transQuery->get();
            $talangan    = $talanganQuery->sum('nominal');
            $omzet       = $transaksi->sum('total_harga');
            $totalKomisi = $transaksi->sum('total_komisi');
            $totalTrans  = $transaksi->count();
            $bonus       = (int) ($this->bonusList[$user->id] ?? 0);

            if ($user->role === 'produksi') {
                $gajiPokok = self::GAJI_PRODUKSI;
                $setoran   = $omzet - $totalKomisi - $talangan;
                $totalGaji = $gajiPokok + $totalKomisi + $bonus;
            } else {
                $gajiPokok = 0;
                $setoran   = $omzet - $totalKomisi - $talangan;
                $totalGaji = $totalKomisi + $bonus;
            }

            return [
                'user'        => $user,
                'total_trans' => $totalTrans,
                'omzet'       => $omzet,
                'komisi'      => $totalKomisi,
                'talangan'    => $talangan,
                'setoran'     => $setoran,
                'gaji_pokok'  => $gajiPokok,
                'bonus'       => $bonus,
                'total_gaji'  => $totalGaji,
            ];
        });
    }

    private function getDetailKaryawan($userId)
    {
        $query = Transaksi::with('produk')->where('user_id', $userId);

        if ($this->periodeTab === 'harian') {
            $query->whereDate('tanggal_transaksi', today());
        } elseif ($this->periodeTab === 'mingguan') {
            $query->whereBetween('tanggal_transaksi', [now()->startOfWeek(), now()->endOfWeek()]);
        } else {
            $query->whereMonth('tanggal_transaksi', $this->filterBulan)
                ->whereYear('tanggal_transaksi', $this->filterTahun);
        }

        return $query->get()
            ->groupBy('produk.nama')
            ->map(function ($items) {
                return [
                    'qty'    => $items->sum('qty'),
                    'omzet'  => $items->sum('total_harga'),
                    'komisi' => $items->sum('total_komisi'),
                ];
            });
    }

    public function render()
    {
        $dataKaryawan = $this->getDataKaryawan();
        $detailData   = $this->detailUserId
            ? $this->getDetailKaryawan($this->detailUserId)
            : collect();
        $detailUser   = $this->detailUserId
            ? User::find($this->detailUserId)
            : null;
        $detailTalangan = $this->detailUserId
            ? $this->getDetailTalangan($this->detailUserId)
            : collect();

        $bulanList = collect(range(1, 12))->mapWithKeys(fn($m) => [
            $m => \Carbon\Carbon::create()->month($m)->translatedFormat('F')
        
            
        ]);

        return view('livewire.bagi-hasil', [
            'dataKaryawan' => $dataKaryawan,
            'detailData'   => $detailData,
            'detailTalangan' => $detailTalangan,

            'detailUser'   => $detailUser,
            'bulanList'    => $bulanList,
            'tahunList'    => range(now()->year, now()->year - 2),
        ]);
    }
}