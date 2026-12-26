<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;

class LayananCatalog extends Component
{
    public $search = '';
    public $filterSatuan = 'semua';

    /**
     * Mengatur filter kategori satuan percetakan.
     */
    public function setFilter(string $satuan): void
    {
        $this->filterSatuan = $satuan;
    }

    /**
     * Merender katalog produk dengan filter kata kunci & kategori satuan.
     */
    public function render()
    {
        $query = Product::with('images');

        if (!empty($this->search)) {
            $query->where('nama_produk', 'like', '%' . $this->search . '%');
        }

        if ($this->filterSatuan !== 'semua') {
            $query->where('satuan', $this->filterSatuan);
        }

        $produk = $query->orderBy('nama_produk', 'asc')->get();

        return view('livewire.layanan-catalog', compact('produk'));
    }
}
