<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Category;
use App\Models\TransactionDetail;
use Livewire\Component;
use Livewire\Attributes\{Layout, Title};
use Illuminate\Support\Facades\DB;

class PublicProductList extends Component
{
    // Judul halaman dan layout utama yang digunakan
    #[Title('Daftar Produk')]
    #[Layout('components.layouts.app')]

    // Properti yang akan dipakai untuk pencarian dan filter kategori
    public $search = '', $selectedCategory = '', $page = 1;

    public function render()
    {
        // Membuat query awal produk, beserta relasi kategori.
        // Hanya menampilkan produk yang masih ada stok.
        $query = Product::with('kategori')->where('stok', '>', 0);

        // Filter pencarian berdasarkan nama produk
        if (!empty($this->search)) {
            $query->where('nama', 'like', '%' . $this->search . '%');
        }

        // Filter kategori (berdasarkan ID kategori)
        if (!empty($this->selectedCategory)) {
            $query->where('id_kategori', $this->selectedCategory);
        }

        // Mengambil 12 produk per halaman
        $products = $query->paginate(12);

        // Mengambil semua kategori untuk ditampilkan pada dropdown kategori
        $categories = Category::all();

        // Produk terbaik (best seller)
        $bestSellingProducts = $this->getBestSellingProducts();

        // Mengirim data ke tampilan (blade)
        return view('livewire.public-product-list', compact('products', 'categories', 'bestSellingProducts'));
    }

    // Event Livewire: ketika kategori berubah, reset halaman ke 1
    // agar tidak terjadi bug halaman kosong
    public function updatedSelectedCategory()
    {
        $this->page = 1;
        $this->search = '';  // Reset pencarian saat kategori dipilih
    }

    // Menghapus pencarian dan filter
    public function clearSearch()
    {
        $this->search = '';
        $this->selectedCategory = '';
        $this->page = 1;
    }

    /**
     * Mengambil daftar produk yang paling laku (best selling)
     * berdasarkan tabel transaction_details.
     */
    private function getBestSellingProducts()
    {
        // Hitung jumlah qty produk yang pernah terjual
        $bestSelling = TransactionDetail::select('id_produk', DB::raw('SUM(qty) as total_qty'))
            ->groupBy('id_produk')
            ->orderByDesc('total_qty')
            ->limit(5)
            ->pluck('id_produk')
            ->toArray();

        // Jika belum ada transaksi sama sekali,
        // tampilkan produk terbaru sebagai rekomendasi
        if (empty($bestSelling)) {
            return Product::with('kategori')
                ->where('stok', '>', 0)
                ->orderByDesc('created_at')
                ->limit(5)
                ->get();
        }

        // Jika sudah ada transaksi, ambil produk berdasarkan hasil best selling
        return Product::with('kategori')
            ->whereIn('id', $bestSelling)
            ->where('stok', '>', 0)
            ->get()
            ->sortByDesc(function ($product) use ($bestSelling) {
                // Urutkan sesuai posisi ID pada array best selling
                return array_search($product->id, $bestSelling);
            });
    }
}
