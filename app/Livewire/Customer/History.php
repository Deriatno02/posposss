<?php

namespace App\Livewire\Customer;

use App\Models\Transaction;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\{Layout, Title};

class History extends Component
{
    #[Title('Riwayat Pesanan')]            // Judul halaman
    #[Layout('components.layouts.app')]    // Menggunakan layout utama

    public function render()
    {
        // Ambil semua transaksi milik customer yang sedang login
        $orders = Transaction::with('transactionDetail.produk') // sertakan detail produk
            ->where('id_customer', Auth::id())                  // filter berdasarkan customer saat ini
            ->orderBy('created_at', 'desc')                     // urutkan dari yang terbaru
            ->paginate(10);                                     // tampilkan 10 riwayat per halaman

        // Kirim data ke tampilan riwayat pesanan
        return view('livewire.customer.history', compact('orders'));
    }

    public function getListeners()
    {
        return [
            // Mendengarkan event real-time dari broadcasting channel "transactions"
            // Jika event TransactionUpdated terjadi, jalankan fungsi refreshOrders()
            'echo:transactions,TransactionUpdated' => 'refreshOrders',
        ];
    }

    public function refreshOrders()
    {
        // Fungsi ini akan memicu Livewire untuk melakukan render ulang
        // Jadi daftar riwayat langsung otomatis ter-update tanpa reload halaman
        $this->render();
    }
}
