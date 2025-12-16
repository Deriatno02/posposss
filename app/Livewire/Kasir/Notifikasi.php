<?php

namespace App\Livewire\Kasir;

use App\Models\Notification;
use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\{Layout, Title};

class Notifikasi extends Component
{
    use WithPagination;

    #[Title('Notifikasi Customer')]          // Judul halaman
    #[Layout('components.layouts.app')]      // Layout utama

    public $pollInterval = 5000; // Interval polling (cek notifikasi setiap 5 detik)

    protected $paginationTheme = 'bootstrap'; // Tema pagination bootstrap

    // Input pencarian dan filter jenis notifikasi
    public $search = '';
    public $filterType = '';

    // Query string agar search dan filter tetap ada saat reload halaman
    protected $queryString = [
        'search' => ['except' => ''],
        'filterType' => ['except' => ''],
    ];

    // Reset halaman pagination saat pencarian diubah
    public function updatingSearch()
    {
        $this->resetPage();
    }

    // Reset halaman pagination saat filter diubah
    public function updatingFilterType()
    {
        $this->resetPage();
    }

    // Tandai satu notifikasi sebagai dibaca
    public function markAsRead($notificationId)
    {
        $notification = Notification::find($notificationId);

        if ($notification) {
            $notification->is_read = true;
            $notification->save();
            session()->flash('success', 'Notifikasi telah ditandai sebagai dibaca!');
        }
    }

    // Tandai SEMUA notifikasi sebagai dibaca
    public function markAllAsRead()
    {
        Notification::where('recipient_user_id', Auth::id())
            ->where('is_read', false)
            ->update(['is_read' => true]);

        session()->flash('success', 'Semua notifikasi telah ditandai sebagai dibaca!');
    }

    public function render()
    {
        // Ambil notifikasi yang ditujukan untuk kasir yang sedang login
        $notifications = Notification::with(['transaction.customer', 'transaction.kasir'])
            ->where('recipient_user_id', Auth::id()) // hanya notifikasi milik kasir ini
            ->when($this->search, function ($query) {
                // Filter berdasarkan pesan notifikasi
                $query->where('message', 'like', '%' . $this->search . '%')
                    // Atau berdasarkan kode transaksi
                    ->orWhereHas('transaction', function ($q) {
                        $q->where('kode', 'like', '%' . $this->search . '%');
                    });
            })
            ->when($this->filterType, function ($query) {
                // Filter berdasarkan jenis notifikasi
                $query->where('type', $this->filterType);
            })
            ->latest()
            ->paginate(10);

        // Hitung jumlah notifikasi yang belum dibaca
        $unreadCount = Notification::where('recipient_user_id', Auth::id())
            ->where('is_read', false)
            ->count();

        // Kirim data ke tampilan
        return view('livewire.kasir.notifikasi', [
            'notifications' => $notifications,
            'unreadCount' => $unreadCount,
        ]);
    }
}
