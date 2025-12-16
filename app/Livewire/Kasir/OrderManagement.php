<?php

namespace App\Livewire\Kasir;

use App\Models\Transaction;
use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\{Layout, Title};

class OrderManagement extends Component
{
    use WithPagination;

    #[Title('Manajemen Pesanan Customer')]       // Judul halaman
    #[Layout('components.layouts.app')]          // Layout utama

    protected $paginationTheme = 'bootstrap';     // Gunakan pagination bootstrap

    public $search = '';                          // Input pencarian kode / nama customer
    public $filterStatus = '';                    // Filter berdasarkan status pesanan

    // Menyimpan nilai search & filter di URL agar tidak hilang saat reload
    protected $queryString = [
        'search' => ['except' => ''],
        'filterStatus' => ['except' => ''],
    ];

    // Reset ke halaman 1 saat search berubah
    public function updatingSearch()
    {
        $this->resetPage();
    }

    // Reset ke halaman 1 saat filter berubah
    public function updatingFilterStatus()
    {
        $this->resetPage();
    }

    /**
     * KONFIRMASI PESANAN
     * Mengubah status dari "menunggu_konfirmasi" → "diproses"
     */
    public function confirmOrder($transactionId)
    {
        DB::beginTransaction(); // Mulai transaksi database

        try {
            $transaction = Transaction::find($transactionId);

            // Pastikan transaksi valid dan statusnya masih menunggu konfirmasi
            if (!$transaction || $transaction->status !== 'menunggu_konfirmasi') {
                session()->flash('error', 'Pesanan tidak dapat dikonfirmasi!');
                return;
            }

            // Update status pesanan
            $transaction->update([
                'status' => 'diproses',
                'id_kasir' => Auth::id()   // Menyimpan kasir yang memproses pesanan
            ]);

            // Kirim notifikasi ke customer
            Notification::create([
                'transaction_id' => $transaction->id,
                'customer_id' => $transaction->id_customer,
                'recipient_user_id' => $transaction->id_customer,
                'type' => 'order_confirmed',
                'message' => 'Pesanan ' . $transaction->kode . ' telah dikonfirmasi dan sedang diproses.',
            ]);

            DB::commit(); // Simpan perubahan
            session()->flash('success', 'Pesanan berhasil dikonfirmasi!');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Gagal mengkonfirmasi pesanan!');
        }
    }

    /**
     * SELESAIKAN PESANAN
     * Mengubah status dari "diproses" → "completed"
     * Mengurangi stok produk
     */
    public function completeOrder($transactionId)
    {
        DB::beginTransaction();

        try {
            $transaction = Transaction::find($transactionId);

            // Pastikan status pesanan benar
            if (!$transaction || $transaction->status !== 'diproses') {
                session()->flash('error', 'Pesanan tidak dapat diselesaikan!');
                return;
            }

            // Update status pesanan
            $transaction->update(['status' => 'completed']);

            // Kurangi stok sesuai barang yang dibeli
            foreach ($transaction->transactionDetail as $detail) {
                $produk = $detail->produk;
                if ($produk) {
                    $produk->decrement('stok', $detail->qty);
                }
            }

            // Kirim notifikasi ke customer
            Notification::create([
                'transaction_id' => $transaction->id,
                'customer_id' => $transaction->id_customer,
                'recipient_user_id' => $transaction->id_customer,
                'type' => 'order_completed',
                'message' => 'Pesanan ' . $transaction->kode . ' telah selesai diproses.',
            ]);

            DB::commit();
            session()->flash('success', 'Pesanan berhasil diselesaikan!');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Gagal menyelesaikan pesanan!');
        }
    }

    /**
     * BATALKAN PESANAN
     * Bisa membatalkan status "menunggu_konfirmasi" atau "diproses"
     */
    public function cancelOrder($transactionId)
    {
        DB::beginTransaction();

        try {
            $transaction = Transaction::find($transactionId);

            // Validasi status yang bisa dibatalkan
            if (!$transaction || !in_array($transaction->status, ['menunggu_konfirmasi', 'diproses'])) {
                session()->flash('error', 'Pesanan tidak dapat dibatalkan!');
                return;
            }

            // Update status
            $transaction->update(['status' => 'cancelled']);

            // Kirim notifikasi ke customer
            Notification::create([
                'transaction_id' => $transaction->id,
                'customer_id' => $transaction->id_customer,
                'recipient_user_id' => $transaction->id_customer,
                'type' => 'order_cancelled',
                'message' => 'Pesanan ' . $transaction->kode . ' telah dibatalkan.',
            ]);

            DB::commit();
            session()->flash('success', 'Pesanan berhasil dibatalkan!');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Gagal membatalkan pesanan!');
        }
    }

    /**
     * RENDER HALAMAN
     * Menampilkan daftar pesanan customer + fitur search + filter status
     */
    public function render()
    {
        $orders = Transaction::with(['customer', 'transactionDetail.produk'])
            ->whereNotNull('id_customer') // Hanya pesanan dari customer (bukan offline)
            ->when($this->search, function ($query) {
                // Pencarian berdasarkan kode transaksi atau nama customer
                $query->where('kode', 'like', '%' . $this->search . '%')
                    ->orWhereHas('customer', function ($q) {
                        $q->where('name', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->filterStatus, function ($query) {
                // Filter berdasarkan status
                $query->where('status', $this->filterStatus);
            })
            ->latest()
            ->paginate(10);

        // Kirim data ke view
        return view('livewire.kasir.order-management', compact('orders'));
    }
}
