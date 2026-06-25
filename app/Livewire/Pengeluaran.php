<?php

namespace App\Livewire;

use App\Models\Pengeluaran as PengeluaranModel;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Pengeluaran extends Component
{
    public $kategori   = '';
    public $nominal    = '';
    public $keterangan = '';
    public $tanggal    = '';
    public $filterTanggal = '';
    public $successMsg = '';
    public $deleteId   = null;

    public function mount()
    {
        $this->tanggal       = today()->toDateString();
        $this->filterTanggal = today()->toDateString();
    }

    public function rules()
    {
        return [
            'kategori' => 'required|in:Tutup Galon,Filter,Token Listrik,Sparepart Motor,Lainnya',
            'nominal'  => 'required|integer|min:1',
            'tanggal'  => 'required|date',
        ];
    }

    public function simpan()
    {
        $this->validate();

        PengeluaranModel::create([
            'user_id'    => Auth::id(),
            'kategori'   => $this->kategori,
            'nominal'    => $this->nominal,
            'keterangan' => $this->keterangan,
            'tanggal'    => $this->tanggal,
        ]);

        $this->successMsg = 'Pengeluaran berhasil dicatat.';
        $this->reset(['kategori', 'nominal', 'keterangan']);
        $this->tanggal = today()->toDateString();
    }

    public function konfirmasiHapus($id)
    {
        $this->deleteId = $id;
    }

    public function hapus()
    {
        PengeluaranModel::findOrFail($this->deleteId)->delete();
        $this->deleteId   = null;
        $this->successMsg = 'Pengeluaran berhasil dihapus.';
    }

    public function render()
    {
        $query = PengeluaranModel::with('user')
            ->orderBy('tanggal', 'desc')
            ->orderBy('created_at', 'desc');

        if ($this->filterTanggal) {
            $query->whereDate('tanggal', $this->filterTanggal);
        }

        $totalFilter = $query->sum('nominal');
        $histori     = $query->get();

        return view('livewire.pengeluaran', [
            'histori'     => $histori,
            'totalFilter' => $totalFilter,
        ]);
    }
}