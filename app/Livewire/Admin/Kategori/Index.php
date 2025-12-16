<?php

namespace App\Livewire\Admin\Kategori;

use App\Models\Category;
use Livewire\Component;
use Livewire\Attributes\{On, Layout, Title};

class Index extends Component
{
    #[Title('Data Kategori')]
    #[Layout('components.layouts.app')]

    // Property
    public $kategori; // Variabel untuk menampung data kategori

    public function mount()
    {
        $this->loadProduk();
    }

    public function loadProduk()
    {
        $this->kategori = Category::all(); // Mengambil data kategori dari database (Livewire lifecycle)
    }

    #[On('hapus')] // Event handler untuk menghapus kategori
    public function hapus($id)
    {
        $kategori = Category::findOrFail($id);
        $kategori->delete();
        $this->loadProduk(); // Refresh data
        session()->flash('success', 'Kategori berhasil dihapus');
    }

    public function render()
    {
        return view('livewire.admin.kategori.index');
    }
}
