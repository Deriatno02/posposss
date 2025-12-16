<?php

namespace App\Livewire\Customer;

use App\Models\Transaction;
use Livewire\Component;
use Livewire\Attributes\{Layout, Title};
use Illuminate\Support\Facades\Auth;

class Payment extends Component
{
    #[Title('Pembayaran')]
    #[Layout('components.layouts.app')]

    // Menyimpan data transaksi yang sedang dibuka
    public $transaction;

    // Menyimpan token pembayaran dari Midtrans
    public $snapToken;

    public function mount($transactionId)
    {
        // Ambil data transaksi milik user yang sedang login
        // Sekaligus mengambil detail produk yang dibeli
        $this->transaction = Transaction::with('transactionDetail.produk')
            ->where('id', $transactionId)
            ->where('id_customer', Auth::id()) // memastikan ini milik user
            ->firstOrFail();

        // Jika snapToken belum ada, buat token baru
        if (!$this->snapToken) {
            $this->snapToken = $this->generatePaymentToken();
        }
    }

    private function generatePaymentToken()
    {
        // Mengatur konfigurasi Midtrans sesuai file config/midtrans.php
        \Midtrans\Config::$serverKey = config('midtrans.server_key');
        \Midtrans\Config::$isProduction = config('midtrans.is_production');
        \Midtrans\Config::$isSanitized = config('midtrans.is_sanitized');
        \Midtrans\Config::$is3ds = config('midtrans.is_3ds');

        // Data pengguna yang melakukan pembayaran
        $user = Auth::user();

        // Data transaksi yang akan dikirim ke Midtrans
        $params = [
            'transaction_details' => [
                // order_id harus unik. Diambil dari kode transaksi
                'order_id' => $this->transaction->kode,

                // Total yang dibayar (total - diskon)
                'gross_amount' => $this->transaction->total - $this->transaction->diskon,
            ],

            // Data customer untuk ditampilkan di halaman pembayaran Midtrans
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
            ],

            // Daftar barang yang dibeli (untuk ditampilkan di Midtrans)
            'item_details' => [],

            // Mengatur batas waktu pembayaran (misalnya 24 jam)
            'expiry' => [
                'start_time' => now()->format('Y-m-d H:i:s T'),
                'unit' => 'hours',
                'duration' => config('midtrans.payment_expiry', 24),
            ],
        ];

        // Tambahkan item detail ke array yang dikirim ke Midtrans
        foreach ($this->transaction->transactionDetail as $detail) {
            $params['item_details'][] = [
                'id' => $detail->produk->id,
                'price' => $detail->harga,
                'quantity' => $detail->qty,
                'name' => $detail->produk->nama,
            ];
        }

        // Coba generate token Snap
        try {
            $snapToken = \Midtrans\Snap::getSnapToken($params);
            return $snapToken;
        } catch (\Exception $e) {
            // Jika terjadi error saat komunikasi dengan Midtrans
            \Illuminate\Support\Facades\Log::error('Midtrans Error: ' . $e->getMessage());
            return null;
        }
    }

    public function render()
    {
        // Menampilkan tampilan halaman pembayaran
        return view('livewire.customer.payment');
    }
}
