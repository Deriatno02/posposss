<?php

namespace App\Livewire\Kasir;

use App\Models\Transaction;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Storage;

class PembayaranCustomer extends Component
{
    // Mengaktifkan fitur pagination dari Livewire
    use WithPagination;

    // Variabel untuk pencarian dan filter status
    public $search = '';
    public $filterStatus = '';

    // Menyimpan transaksi yang sedang dipilih (untuk ditampilkan detailnya)
    public $selectedTransaction = null;

    // Agar nilai pencarian & filter tetap ada di URL
    // Contoh: ?search=AB&filterStatus=diproses
    protected $queryString = [
        'search' => ['except' => ''],        // Tidak disimpan jika kosong
        'filterStatus' => ['except' => ''],  // Tidak disimpan jika kosong
    ];

    // Fungsi utama untuk menampilkan halaman / data
    public function render()
    {
        // Query awal: ambil transaksi lengkap beserta relasi customer & produk
        $query = Transaction::with(['customer', 'transactionDetail.produk']);

        // Jika pengguna mengisi kolom search...
        if ($this->search) {
            $query->where(function ($q) {
                // Cari berdasarkan kode transaksi
                $q->where('kode', 'like', '%' . $this->search . '%')
                  // Atau cari berdasarkan nama customer
                  ->orWhereHas('customer', function ($customerQuery) {
                      $customerQuery->where('name', 'like', '%' . $this->search . '%');
                  });
            });
        }

        // Jika pengguna memilih status, filter data
        if ($this->filterStatus) {
            $query->where('status', $this->filterStatus);
        }

        // Urutkan transaksi dari yang terbaru lalu paginasi 10 item per halaman
        $transactions = $query->orderBy('created_at', 'desc')->paginate(10);

        // Kirim data ke view Livewire
        return view('livewire.kasir.pembayaran-customer', compact('transactions'));
    }

    // Fungsi untuk mengubah status transaksi (dipanggil dari tombol)
    public function ubahStatus($id, $status)
    {
        // Cari transaksi berdasarkan ID
        $transaction = Transaction::find($id);

        // Jika transaksi tidak ditemukan
        if (!$transaction) {
            session()->flash('error', 'Transaksi tidak ditemukan.');
            return;
        }

        // Daftar status yang diperbolehkan dalam sistem
        $validStatuses = ['pending', 'menunggu_konfirmasi', 'diproses', 'dikirim', 'selesai'];

        // Jika status yang dikirim tidak ada dalam daftar valid
        if (!in_array($status, $validStatuses)) {
            session()->flash('error', 'Status tidak valid.');
            return;
        }

        // Jika valid → update status transaksi
        $transaction->update(['status' => $status]);

        // Tampilkan pesan sukses
        session()->flash('success', 'Status transaksi berhasil diubah.');
    }

    // Untuk membuka modal detail produk dalam transaksi
    public function lihatDetailProduk($transactionId)
    {
        // Ambil transaksi beserta detail produk yang dibeli
        $this->selectedTransaction = Transaction::with(['transactionDetail.produk'])->find($transactionId);

        // Kirim event ke frontend untuk membuka modal
        $this->dispatch('open-product-detail-modal');
    }

    // Menghapus pencarian & filter (reset ke kondisi awal)
    public function resetFilters()
    {
        $this->search = '';
        $this->filterStatus = '';
        $this->resetPage(); // Reset ke halaman 1
    }
}
