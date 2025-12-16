<?php

namespace App\Livewire\Customer;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\Attributes\{Layout, Title, Url};
use Midtrans\Config;
use Midtrans\Snap;

class Order extends Component
{
    use WithFileUploads;

    #[Title('Pesan Online')]
    #[Layout('components.layouts.app')]

    // Variabel untuk menyimpan data keranjang, total harga, dan diskon
    public $keranjang = [], $total = 0, $diskon = 0;

    // Variabel untuk pencarian dan filter kategori
    public $search = '', $selectedCategory = '';

    // Metode pembayaran default adalah online (bisa diubah ke COD)
    public $paymentMethod = 'online';

    // Jenis pembayaran online (transfer atau dine-in)
    public $onlinePaymentType = 'transfer';

    // Tipe pesanan (dibawa pulang / makan ditempat)
    public $orderType = 'takeaway';

    // Variabel untuk upload bukti transfer
    public $bukti_transfer;

    // Nomor meja (khusus dine-in)
    public $nomor_meja;

    // Data identitas pembayar saat transfer
    public $payer_name, $payer_phone, $payer_address;

    // Nomor meja dine-in
    public $nomorMeja = null;

    // Bukti transfer (versi Livewire)
    public $buktiTransfer;

    // Status apakah user memilih dine-in
    public $dineIn = false;

    // Digunakan untuk mereset input file agar bisa upload ulang
    public $buktiKey = 0;

    // Link WhatsApp customer
    public $whatsapp_link;

    // Untuk menerima produk langsung dari halaman dashboard
    #[Url]
    public $product = null;

    public function mount()
    {
        // Konfigurasi untuk menggunakan Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        // Jika ada produk dikirim lewat URL, langsung masukkan ke keranjang
        if ($this->product) {
            $this->tambahProduk($this->product);
        }
    }

    public function render()
    {
        // Ambil produk yang masih punya stok
        $query = Product::with('kategori')->where('stok', '>', 0);

        // Jika ada kata kunci pencarian
        if (!empty($this->search)) {
            $query->where('nama', 'like', '%' . $this->search . '%');
        }

        // Jika ada kategori dipilih
        if (!empty($this->selectedCategory)) {
            $query->where('id_kategori', $this->selectedCategory);
        }

        // Pagination 12 produk per halaman
        $barang = $query->paginate(12);
        $categories = \App\Models\Category::all();

        return view('livewire.customer.order', compact('barang', 'categories'));
    }

    public function tambahProduk($produkId)
    {
        // Ambil data produk berdasarkan ID
        $produk = Product::find($produkId);

        // Jika produk kosong atau stok habis
        if (!$produk || $produk->stok <= 0) {
            session()->flash('error', 'Produk tidak tersedia!');
            return;
        }

        $this->tambahKeKeranjang($produk);
    }

    private function tambahKeKeranjang($produk)
    {
        // Jika produk sudah ada di keranjang, tambah jumlahnya
        foreach ($this->keranjang as &$item) {
            if ($item['id'] == $produk->id) {
                $item['qty']++;
                $item['subtotal'] = $item['qty'] * $item['harga'];
                $this->hitungTotal();
                return;
            }
        }

        // Jika produk belum ada di keranjang, tambahkan baru
        $this->keranjang[] = [
            'id' => $produk->id,
            'nama' => $produk->nama,
            'qty' => 1,
            'harga' => $produk->harga_jual,
            'subtotal' => $produk->harga_jual,
        ];

        $this->hitungTotal();
    }

    public function tambahQty($produkId)
    {
        // Tambah jumlah produk di keranjang
        foreach ($this->keranjang as &$item) {
            if ($item['id'] == $produkId) {
                $item['qty']++;
                $item['subtotal'] = $item['qty'] * $item['harga'];
                break;
            }
        }
        $this->hitungTotal();
    }

    public function kurangiQty($produkId)
    {
        // Kurangi jumlah, jika qty = 0 maka hapus dari keranjang
        foreach ($this->keranjang as $key => &$item) {
            if ($item['id'] == $produkId) {
                $item['qty']--;
                if ($item['qty'] <= 0) {
                    unset($this->keranjang[$key]);
                } else {
                    $item['subtotal'] = $item['qty'] * $item['harga'];
                }
                break;
            }
        }
        $this->hitungTotal();
    }

    public function clearSearch()
    {
        // Reset pencarian dan kategori
        $this->search = '';
        $this->selectedCategory = '';
    }

    public function hitungTotal()
    {
        // Total = jumlah subtotal semua item
        $this->total = collect($this->keranjang)->sum('subtotal');

        // Diskon diberikan jika total mencapai 50.000
        $this->diskon = ($this->total >= 50000) ? 5000 : 0;
    }

    public function placeOrder()
    {
        // Cek kalau keranjang kosong
        if (empty($this->keranjang)) {
            session()->flash('error', 'Keranjang kosong!');
            return;
        }

        // Validasi berdasarkan metode pembayaran
        if ($this->paymentMethod === 'online') {

            // Jika pembayaran online via transfer
            if ($this->onlinePaymentType === 'transfer') {
                if (empty($this->payer_name) || empty($this->payer_phone) || 
                    empty($this->payer_address) || !$this->buktiTransfer) {

                    session()->flash('error', 'Semua data pembayaran transfer harus diisi!');
                    return;
                }
            }

            // Jika online tetapi dine-in
            elseif ($this->onlinePaymentType === 'dine_in') {
                if (empty($this->payer_name) || empty($this->nomorMeja) || 
                    empty($this->whatsapp_link) || !$this->buktiTransfer) {

                    session()->flash('error', 'Nama, meja, WhatsApp, dan bukti transfer wajib untuk dine-in!');
                    return;
                }
            }
        } 
        
        // Jika metode pembayaran COD
        elseif ($this->paymentMethod === 'cod') {
            if (empty($this->payer_name) || empty($this->payer_phone) || 
                empty($this->payer_address) || empty($this->whatsapp_link)) {

                session()->flash('error', 'Nama, telepon, alamat, dan WhatsApp wajib untuk COD!');
                return;
            }
        }

        // Mulai transaksi database
        DB::beginTransaction();

        // Generate kode pesanan unik
        $kode = $this->generateUniqueOrderCode();

        // Simpan transaksi utama
        $trx = Transaction::create([
            'id_customer' => Auth::id(),
            'total' => $this->total,
            'diskon' => $this->diskon,
            'kode' => $kode,
            'status' => 'menunggu_konfirmasi',
            'payment_method' => $this->paymentMethod,
            'online_payment_type' => $this->onlinePaymentType,
        ]);

        if ($trx) {

            // Simpan detail setiap produk
            foreach ($this->keranjang as $item) {
                TransactionDetail::create([
                    'id_transaksi' => $trx->id,
                    'id_produk' => $item['id'],
                    'qty' => $item['qty'],
                    'harga' => $item['harga'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            // Proses data tambahan berdasarkan metode pembayaran
            if ($this->paymentMethod === 'online') {

                // Upload bukti transfer
                if ($this->buktiTransfer) {
                    $path = $this->buktiTransfer->store('bukti_transfer', 'public');
                    $trx->bukti_transfer = $path;
                }

                // Jika transfer biasa
                if ($this->onlinePaymentType === 'transfer') {
                    $trx->payer_name = $this->payer_name;
                    $trx->payer_phone = $this->payer_phone;
                    $trx->payer_address = $this->payer_address;
                    $trx->whatsapp_link = $this->whatsapp_link;
                }

                // Jika dine-in
                elseif ($this->onlinePaymentType === 'dine_in') {
                    $trx->nomor_meja = $this->nomorMeja;
                    $trx->payer_name = $this->payer_name;
                    $trx->whatsapp_link = $this->whatsapp_link;
                }
            }

            // Proses pembayaran COD
            elseif ($this->paymentMethod === 'cod') {
                $trx->payer_name = $this->payer_name;
                $trx->payer_phone = $this->payer_phone;
                $trx->payer_address = $this->payer_address;
                $trx->whatsapp_link = $this->whatsapp_link;
            }

            $trx->save();

            // Buat notifikasi untuk user dengan role "kasir"
            $kasirUsers = \App\Models\User::where('role', 'kasir')->get();
            $paymentMethodMessage = '';

            if ($this->paymentMethod === 'online') {
                if ($this->onlinePaymentType === 'transfer') {
                    $paymentMethodMessage = 'Bayar Online - Upload Bukti Transfer';
                } elseif ($this->onlinePaymentType === 'dine_in') {
                    $paymentMethodMessage = 'Bayar Online - Makan di Tempat';
                }
            } else {
                $paymentMethodMessage = 'Bayar di Tempat (COD)';
            }

            foreach ($kasirUsers as $kasir) {
                Notification::create([
                    'transaction_id' => $trx->id,
                    'customer_id' => Auth::id(),
                    'recipient_user_id' => $kasir->id,
                    'type' => 'order_created',
                    'message' => 'Pesanan baru ' . $trx->kode . ' telah dibuat. Metode pembayaran: ' . $paymentMethodMessage . '.',
                ]);
            }

            DB::commit();

            // Notifikasi ke user
            session()->flash('success', 'Pesanan berhasil dibuat! Kasir akan memproses pesanan Anda.');

            // Refresh riwayat pesanan
            $this->dispatch('orderPlaced');

            // Hapus keranjang
            $this->resetKeranjang();

        } else {
            DB::rollBack();
            session()->flash('error', 'Gagal membuat pesanan!');
        }
    }

    private function generatePaymentToken($transaction)
    {
        // Mengatur kembali konfigurasi Midtrans
        Config::$serverKey = config('midtrans.server_key');
        Config::$isProduction = config('midtrans.is_production');
        Config::$isSanitized = config('midtrans.is_sanitized');
        Config::$is3ds = config('midtrans.is_3ds');

        // Set data customer
        $user = Auth::user();

        // Data transaksi yang akan dikirim ke Midtrans
        $params = [
            'transaction_details' => [
                'order_id' => $transaction->kode,
                'gross_amount' => $transaction->total - $transaction->diskon,
            ],
            'customer_details' => [
                'first_name' => $user->name,
                'email' => $user->email,
            ],
            'item_details' => [],
            'expiry' => [
                'start_time' => now()->format('Y-m-d H:i:s T'),
                'unit' => 'hours',
                'duration' => config('midtrans.payment_expiry', 24),
            ],
        ];

        // Tambahkan daftar produk yang dibeli
        foreach ($transaction->transactionDetail as $detail) {
            $params['item_details'][] = [
                'id' => $detail->produk->id,
                'price' => $detail->harga,
                'quantity' => $detail->qty,
                'name' => $detail->produk->nama,
            ];
        }

        // Coba mendapatkan snap token
        try {
            return Snap::getSnapToken($params);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Midtrans Error: ' . $e->getMessage());
            return null;
        }
    }

    private function generateUniqueOrderCode()
    {
        // Fungsi untuk membuat kode pesanan unik (menghindari duplikasi)
        $maxRetries = 10;
        $attempt = 0;

        do {
            $today = now()->format('Ymd');
            $countToday = Transaction::whereDate('created_at', today())->count() + 1;
            $urutan = str_pad($countToday, 3, '0', STR_PAD_LEFT);
            $kode = 'ORDER-' . $today . '-' . $urutan;

            $exists = Transaction::where('kode', $kode)->exists();

            if (!$exists) {
                return $kode;
            }

            $attempt++;
            usleep(10000); // jeda 10ms

        } while ($attempt < $maxRetries);

        // Jika tetap gagal, gunakan timestamp
        return 'ORDER-' . $today . '-' . time();
    }

    public function resetKeranjang()
    {
        // Reset semua data setelah pesanan selesai
        $this->keranjang = [];
        $this->total = $this->diskon = 0;
        $this->buktiTransfer = null;
        $this->nomorMeja = null;
        $this->payer_name = null;
        $this->payer_phone = null;
        $this->payer_address = null;
        $this->whatsapp_link = null;
        $this->buktiKey++; // Reset input file
    }

    public function closeOrderDetails()
    {
        // Menutup tampilan detail pesanan
        $this->showOrderDetails = false;
        $this->lastTransaction = null;
    }
}
