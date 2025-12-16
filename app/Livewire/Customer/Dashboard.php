<?php

namespace App\Livewire\Customer;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\{Layout, Title};

class Dashboard extends Component
{
    #[Title('Dashboard Customer')]       // Judul halaman
    #[Layout('components.layouts.app')]  // Layout yang digunakan

    // Properti yang menampung input pencarian dan kategori
    public $search = '', $selectedCategory = '';

    public function render()
    {
        // Ambil produk yang stoknya masih tersedia
        $query = Product::with('kategori')->where('stok', '>', 0);

        // Jika user mengetik pencarian
        if (!empty($this->search)) {
            $query->where('nama', 'like', '%' . $this->search . '%');
        }

        // Jika user memilih kategori tertentu
        if (!empty($this->selectedCategory)) {
            $query->where('id_kategori', $this->selectedCategory);
        }

        // Paginate produk biar tampil per 12 item
        $products = $query->paginate(12);

        // Ambil semua kategori untuk dropdown filter
        $categories = Category::all();

        // Kirim data produk & kategori ke tampilan
        return view('livewire.customer.dashboard', compact('products', 'categories'));
    }

    // Reset pencarian & kategori ke default
    public function clearSearch()
    {
        $this->search = '';
        $this->selectedCategory = '';
    }

    // Fungsi ketika user menekan tombol “Tambah ke Keranjang”
    public function addToCart($productId)
    {
        // Redirect ke halaman order dengan membawa ID produk
        return $this->redirect(
            route('customer.order', ['product' => $productId]),
            navigate: true
        );
    }
}
