<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\TransactionDetail;
use Illuminate\Support\Facades\DB;

class AboutController extends Controller
{
    public function index()
    {
        // Ambil semua produk dengan stok > 0
        $products = Product::with('kategori')
            ->where('stok', '>', 0)
            ->orderByDesc('created_at')
            ->get();

        return view('public.about', compact('products'));
    }
}
