<?php

namespace App\Livewire\Transaksi;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Notification;
use Livewire\Attributes\{Layout, Title};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RiwayatTransaksi extends Component
{
    use WithPagination; // Mengaktifkan fitur pagination di Livewire

    #[Title('Riwayat Transaksi')] // Judul halaman
    #[Layout('components.layouts.app')] // Template layout yang digunakan

    // Live update setiap 5 detik (tanpa reload)
    public $pollInterval = 5000;

    protected $paginationTheme = 'bootstrap'; // Style pagination pakai Bootstrap

    // Variabel pencarian & filter tanggal
    public $search = '';
    public $filterTanggal = '';

    // Menyimpan search & filter ke URL agar tetap ada saat reload
    protected $queryString = [
        'search' => ['except' => ''],
        'filterTanggal' => ['except' => ''],
    ];

    // Saat search berubah → kembali ke halaman 1
    public function updatingSearch()
    {
        $this->resetPage();
    }

    // Saat filter berubah → kembali ke halaman 1
    public function updatingFilterTanggal()
    {
        $this->resetPage();
    }

    /**
     * =======================
     *        CETAK STRUK
     * =======================
     * Mengirim data transaksi ke JavaScript untuk dicetak
     */
    public function cetakStruk($transactionId)
    {
        $transaction = Transaction::with(['transactionDetail.produk', 'kasir'])
            ->find($transactionId);

        // Kirim event Livewire ke JS untuk mencetak struk
        $this->dispatch('printReceipt', [
            'transaction' => $transaction->toArray(),
            'details' => $transaction->transactionDetail->map(function ($item) {
                return [
                    'qty' => $item->qty,
                    'harga_jual' => $item->produk->harga_jual,
                    'subtotal' => $item->subtotal,
                    'produk' => [
                        'nama' => $item->produk->nama
                    ]
                ];
            })->toArray()
        ]);
    }

    /**
     * ==============================
     *   UBAH STATUS TRANSAKSI
     * ==============================
     */
    public function ubahStatus($id, $status)
    {
        // Hanya kasir yang boleh ubah status
        if (Auth::user()->role !== 'kasir') {
            session()->flash('error', 'Hanya kasir yang dapat mengubah status!');
            return;
        }

        $transaction = Transaction::find($id);

        if (!$transaction) {
            session()->flash('error', 'Transaksi tidak ditemukan!');
            return;
        }

        // Validasi perubahan status berdasarkan kode ORDER- atau TRX-
        if (!$this->isValidStatusChange($transaction->kode, $transaction->status, $status)) {
            session()->flash('error', 'Perubahan status tidak diizinkan!');
            return;
        }

        $transaction->status = $status;
        $transaction->id_kasir = Auth::id(); // Catat kasir siapa yang ubah
        $transaction->save();

        /**
         * Kirim notifikasi ke customer jika transaksi berupa ORDER- (pesanan online)
         */
        if (str_starts_with($transaction->kode, 'ORDER-') && $transaction->customer) {

            // Label status yang lebih mudah dibaca
            $statusLabels = [
                'menunggu_konfirmasi' => 'Menunggu Konfirmasi',
                'diproses' => 'Pesanan Diterima',
                'dikirim' => 'Pesanan Diantar',
                'selesai' => 'Pesanan Diterima Pelanggan',
                'pending' => 'Menunggu Pembayaran',
                'paid' => 'Dibayar',
                'failed' => 'Gagal',
                'cancelled' => 'Dibatalkan',
                'expired' => 'Kadaluarsa',
            ];

            $newStatusLabel = $statusLabels[$status] ?? ucfirst($status);

            Notification::create([
                'transaction_id' => $transaction->id,
                'customer_id' => $transaction->customer->id,
                'recipient_user_id' => $transaction->customer->id,
                'type' => 'status_updated',
                'message' => "Status pesanan {$transaction->kode} telah diubah menjadi: {$newStatusLabel}",
            ]);
        }

        session()->flash('success', 'Status transaksi berhasil diubah!');
    }

    /**
     * Validasi status berdasarkan tipe transaksi (ORDER- vs TRX-)
     */
    private function isValidStatusChange($kode, $currentStatus, $newStatus)
    {
        // Alur status pesanan online (ORDER-)
        if (str_starts_with($kode, 'ORDER-')) {
            $allowedTransitions = [
                'menunggu_konfirmasi' => ['diproses'],
                'diproses' => ['dikirim'],
                'dikirim' => ['selesai'],
                'selesai' => [], // Tidak boleh berubah lagi
            ];
            return in_array($newStatus, $allowedTransitions[$currentStatus] ?? []);
        }

        // Alur untuk TRX- (transaksi kasir biasa)
        if (str_starts_with($kode, 'TRX-')) {
            $allowedTransitions = [
                'pending' => ['selesai'],
                'selesai' => [],
            ];
            return in_array($newStatus, $allowedTransitions[$currentStatus] ?? []);
        }

        return false;
    }

    /**
     * Ambil status lanjutan berdasarkan status saat ini
     */
    public function getNextStatus($kode, $currentStatus)
    {
        if (str_starts_with($kode, 'ORDER-')) {
            $statusFlow = [
                'menunggu_konfirmasi' => 'diproses',
                'diproses' => 'dikirim',
                'dikirim' => 'selesai',
            ];
            return $statusFlow[$currentStatus] ?? null;
        }

        if (str_starts_with($kode, 'TRX-')) {
            return $currentStatus === 'pending' ? 'selesai' : null;
        }

        return null;
    }

    /**
     * KONFIRMASI PESANAN → Hanya untuk ORDER-
     */
    public function confirmOrder($transactionId)
    {
        DB::beginTransaction();

        try {
            $transaction = Transaction::find($transactionId);

            if (!$transaction || $transaction->status !== 'menunggu_konfirmasi') {
                session()->flash('error', 'Pesanan tidak dapat dikonfirmasi!');
                return;
            }

            // Ubah ke status diproses
            $transaction->update([
                'status' => 'diproses',
                'id_kasir' => Auth::id(),
            ]);

            // Buat notifikasi customer
            Notification::create([
                'transaction_id' => $transaction->id,
                'customer_id' => $transaction->id_customer,
                'recipient_user_id' => $transaction->id_customer,
                'type' => 'order_confirmed',
                'message' => 'Pesanan ' . $transaction->kode . ' telah dikonfirmasi.',
            ]);

            DB::commit();
            session()->flash('success', 'Pesanan berhasil dikonfirmasi!');

        } catch (\Exception $e) {
            DB::rollBack();
            session()->flash('error', 'Gagal mengkonfirmasi pesanan!');
        }
    }

    /**
     * SELESAIKAN PESANAN → stok produk berkurang
     */
    public function completeOrder($transactionId)
    {
        DB::beginTransaction();

        try {
            $transaction = Transaction::find($transactionId);

            if (!$transaction || $transaction->status !== 'diproses') {
                session()->flash('error', 'Pesanan tidak dapat diselesaikan!');
                return;
            }

            $transaction->update(['status' => 'completed']);

            // Kurangi stok produk
            foreach ($transaction->transactionDetail as $detail) {
                if ($detail->produk) {
                    $detail->produk->decrement('stok', $detail->qty);
                }
            }

            // Notifikasi customer
            Notification::create([
                'transaction_id' => $transaction->id,
                'customer_id' => $transaction->id_customer,
                'recipient_user_id' => $transaction->id_customer,
                'type' => 'order_completed',
                'message' => 'Pesanan ' . $transaction->kode . ' telah selesai.',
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
     */
    public function cancelOrder($transactionId)
    {
        DB::beginTransaction();

        try {
            $transaction = Transaction::find($transactionId);

            if (!$transaction || !in_array($transaction->status, ['menunggu_konfirmasi', 'diproses'])) {
                session()->flash('error', 'Pesanan tidak dapat dibatalkan!');
                return;
            }

            $transaction->update(['status' => 'cancelled']);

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
     * HAPUS TRANSAKSI (kasir saja)
     */
    public function hapusTransaksi($transactionId)
    {
        if (Auth::user()->role !== 'kasir') {
            session()->flash('error', 'Hanya kasir yang dapat menghapus transaksi!');
            return;
        }

        DB::beginTransaction();

        try {
            $transaction = Transaction::find($transactionId);

            if (!$transaction) {
                session()->flash('error', 'Transaksi tidak ditemukan!');
                return;
            }

            if ($transaction->status === 'completed') {
                session()->flash('error', 'Transaksi selesai tidak boleh dihapus!');
                return;
            }

            // Hapus notifikasi terkait transaksi
            Notification::where('transaction_id', $transactionId)->delete();

            // Hapus detail transaksi
            DB::table('transaction_details')->where('id_transaksi', $transactionId)->delete();

            // Hapus transaksi
            DB::table('transactions')->where('id', $transactionId)->delete();

            DB::commit();
            session()->flash('success', 'Transaksi berhasil dihapus!');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error deleting transaction: ' . $e->getMessage());
            session()->flash('error', 'Gagal menghapus transaksi!');
        }
    }

    /**
     * RENDER HALAMAN → semua filter, search, role logic
     */
    public function render()
    {
        $transactions = Transaction::with(['kasir', 'customer', 'transactionDetail.produk'])

            /**
             * Jika AKUNNYA KASIR
             * → lihat semua transaksi customer
             * → juga tampilkan transaksi yang pernah ditangani kasir ini
             */
            ->when(Auth::user()->role === 'kasir', function ($query) {
                $query->where(function ($q) {
                    $q->whereNotNull('id_customer')
                      ->orWhere('id_kasir', Auth::id());
                });
            })

            /**
             * Jika AKUN CUSTOMER
             * → hanya tampilkan pesanan ORDER miliknya
             */
            ->when(Auth::user()->role === 'customer', function ($query) {
                $query->where('id_customer', Auth::id())
                    ->where('kode', 'like', 'ORDER-%');
            })

            // Pencarian kode / nama kasir / customer
            ->when($this->search, function ($query) {
                $query->where('kode', 'like', '%' . $this->search . '%')
                      ->orWhereHas('kasir', fn($q) => $q->where('name', 'like', '%' . $this->search . '%'))
                      ->orWhereHas('customer', fn($q) => $q->where('name', 'like', '%' . $this->search . '%'));
            })

            // Filter tanggal: hari ini, minggu ini, bulan ini
            ->when($this->filterTanggal, function ($query) {
                if ($this->filterTanggal === 'hari_ini') {
                    $query->whereDate('created_at', today());
                } elseif ($this->filterTanggal === 'minggu_ini') {
                    $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
                } elseif ($this->filterTanggal === 'bulan_ini') {
                    $query->whereMonth('created_at', now()->month)
                          ->whereYear('created_at', now()->year);
                }
            })

            ->latest()
            ->paginate(10);

        // Kirim data ke view
        return view('livewire.transaksi.riwayat-transaksi', [
            'transactions'     => $transactions,
            'totalPenjualan'   => $this->getTotalPenjualan(),
            'transaksiHariIni' => $this->getTransaksiHariIni(),
            'pendingOrders'    => $this->getPendingOrdersCount(),
        ]);
    }

    /**
     * ===============================
     *     INFORMASI STATISTIK
     * ===============================
     */

    // Total penjualan (berbeda jika customer)
    private function getTotalPenjualan()
    {
        if (Auth::user()->role === 'customer') {
            return Transaction::where('id_customer', Auth::id())
                ->where('kode', 'like', 'ORDER-%')
                ->sum('total');
        }
        return Transaction::sum('total');
    }

    // Hitung transaksi hari ini
    private function getTransaksiHariIni()
    {
        if (Auth::user()->role === 'customer') {
            return Transaction::where('id_customer', Auth::id())
                ->where('kode', 'like', 'ORDER-%')
                ->whereDate('created_at', today())
                ->count();
        }
        return Transaction::whereDate('created_at', today())->count();
    }

    // Hitung pesanan pending (menunggu konfirmasi)
    private function getPendingOrdersCount()
    {
        if (Auth::user()->role === 'customer') {
            return Transaction::where('id_customer', Auth::id())
                ->where('kode', 'like', 'ORDER-%')
                ->where('status', 'menunggu_konfirmasi')
                ->count();
        }

        if (Auth::user()->role !== 'kasir') {
            return 0;
        }

        return Transaction::where('status', 'menunggu_konfirmasi')
            ->whereNotNull('id_customer')
            ->count();
    }
}
