<?php

namespace App\Livewire\Admin\Produk;

use App\Models\Product; // Mengimpor model Product untuk akses data produk dari database
use Illuminate\Support\Facades\Storage;
use Livewire\Attributes\{On, Layout, Title};
use Livewire\Component;

class Index extends Component

{
    #[Title('Data Produk')]
    #[Layout('components.layouts.app')]

    // Property
    public $produk; // Variabel untuk menampung data produk

    public function mount()
    {
        $this->loadProduk();
    }

    public function loadProduk()
    {
        $this->produk = Product::with('kategori')->latest()->get();
    }


    #[On('hapus')]
    public function hapus($id)
    {
        $produk = Product::findOrFail($id);

        Storage::disk('public')->delete($produk->foto); // tambahkan ini guna (Menghapus gambar produk dari storage)

        $produk->delete();
        $this->loadProduk(); // Refresh data
        session()->flash('success', 'Produk berhasil dihapus');
    }

    public function render()
    {
        // Menampilkan tampilan komponen Livewire sesuai folder & file
        return view('livewire.admin.produk.index');
    }
}
