<?php

namespace App\Livewire;

use App\Models\Talangan as TalanganModel;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Talangan extends Component
{
    public $nominal    = '';
    public $keterangan = '';
    public $tanggal    = '';
    public $successMsg = '';
    public $deleteId   = null;
    public $periodeTab = 'harian';
    public $filterTanggal = '';
    public $filterMinggu  = '';
    public $filterBulan   = '';
    public $filterTahun   = '';

    public function mount()
    {
        $this->tanggal       = today()->toDateString();
        $this->filterTanggal = today()->toDateString();
        $this->filterMinggu  = now()->format('Y-\WW');
        $this->filterBulan   = now()->month;
        $this->filterTahun   = now()->year;
    }

    public function rules()
    {
        return [
            'nominal'    => 'required|integer|min:1',
            'keterangan' => 'required|string|max:255',
            'tanggal'    => 'required|date',
        ];
    }

    public function simpan()
    {
        $this->validate();

        TalanganModel::create([
            'user_id'    => Auth::id(),
            'nominal'    => $this->nominal,
            'keterangan' => $this->keterangan,
            'tanggal'    => $this->tanggal,
            'status'     => 'pending',
        ]);

        $this->successMsg = 'Talangan berhasil dicatat.';
        $this->reset(['nominal', 'keterangan']);
        $this->tanggal = today()->toDateString();
    }

    public function konfirmasiHapus($id)
    {
        $this->deleteId = $id;
    }

    public function hapus()
    {
        TalanganModel::where('user_id', Auth::id())
            ->findOrFail($this->deleteId)
            ->delete();
        $this->deleteId   = null;
        $this->successMsg = 'Talangan berhasil dihapus.';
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

        $riwayat = TalanganModel::where('user_id', Auth::id())
            ->whereDate('tanggal', '>=', $dari)
            ->whereDate('tanggal', '<=', $sampai)
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        $totalPeriode = $riwayat->sum('nominal');

        $totalHariIni = TalanganModel::where('user_id', Auth::id())
            ->whereDate('tanggal', today())
            ->sum('nominal');

        return view('livewire.talangan', [
            'riwayat'      => $riwayat,
            'totalPeriode' => $totalPeriode,
            'totalHariIni' => $totalHariIni,
            'dari'         => $dari,
            'sampai'       => $sampai,
        ]);
    }
}