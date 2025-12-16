<div class="page-heading">
    <div class="page-title mb-3">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Notifikasi Pesanan</h3>
                <p class="text-subtitle text-muted">Pantau pesanan baru dari customer secara real-time</p>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Flash Messages -->
        @if(session()->has('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session()->has('error'))
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Unread Count Badge -->
        @if($unreadCount > 0)
            <div class="alert alert-info">
                <i class="fas fa-bell me-2"></i>
                Anda memiliki <strong>{{ $unreadCount }}</strong> notifikasi belum dibaca.
                <button wire:click="markAllAsRead" class="btn btn-sm btn-outline-primary ms-2">
                    Tandai Semua Dibaca
                </button>
            </div>
        @endif

        <!-- Search and Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" wire:model.live.debounce.300ms="search" class="form-control" placeholder="Cari kode pesanan atau pesan...">
                    </div>
                    <div class="col-md-4">
                        <select wire:model.live="filterType" class="form-select">
                            <option value="">Semua Tipe</option>
                            <option value="order_created">Pesanan Baru</option>
                            <option value="order_updated">Pesanan Diupdate</option>
                            <option value="payment_received">Pembayaran Diterima</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        @if($search || $filterType)
                            <button wire:click="$set('search', ''); $set('filterType', '')" class="btn btn-secondary w-100">Reset</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Notifications List -->
        <div class="card">
            <div class="card-body">
                @forelse($notifications as $notification)
                    <div class="notification-item border-bottom py-3 {{ !$notification->is_read ? 'bg-light' : '' }}">
                        <div class="d-flex justify-content-between align-items-start">
                            <div class="flex-grow-1">
                                <div class="d-flex align-items-center mb-2">
                                    @if($notification->type === 'order_created')
                                        <span class="badge bg-success me-2">
                                            <i class="fas fa-shopping-cart me-1"></i>Pesanan Baru
                                        </span>
                                    @elseif($notification->type === 'order_updated')
                                        <span class="badge bg-info me-2">
                                            <i class="fas fa-edit me-1"></i>Update Pesanan
                                        </span>
                                    @elseif($notification->type === 'payment_received')
                                        <span class="badge bg-primary me-2">
                                            <i class="fas fa-money-bill-wave me-1"></i>Pembayaran
                                        </span>
                                    @else
                                        <span class="badge bg-secondary me-2">{{ $notification->type }}</span>
                                    @endif

                                    @if(!$notification->is_read)
                                        <span class="badge bg-danger">Belum Dibaca</span>
                                    @endif
                                </div>

                                <p class="mb-2">{{ $notification->message }}</p>

                                @if($notification->transaction)
                                    <div class="row">
                                        <div class="col-md-6">
                                            <small class="text-muted">
                                                <strong>Kode Pesanan:</strong> {{ $notification->transaction->kode }}
                                            </small>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted">
                                                <strong>Customer:</strong> {{ $notification->transaction->customer->name ?? 'N/A' }}
                                            </small>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted">
                                                <strong>Total:</strong> Rp {{ number_format($notification->transaction->total, 0, ',', '.') }}
                                            </small>
                                        </div>
                                        <div class="col-md-6">
                                            <small class="text-muted">
                                                <strong>Waktu:</strong> {{ $notification->created_at->diffForHumans() }}
                                            </small>
                                        </div>
                                    </div>

                                    <!-- Payment Method Specific Info -->
                                    @if($notification->transaction->payment_method === 'online' && $notification->transaction->online_payment_type === 'transfer')
                                        <div class="alert alert-primary mt-2 py-2">
                                            <small>
                                                <i class="fas fa-credit-card me-1"></i>
                                                <strong>Bayar Online - Upload Bukti Transfer</strong><br>
                                                Nama: {{ $notification->transaction->payer_name ?: '-' }} |
                                                Telepon: {{ $notification->transaction->payer_phone ?: '-' }}
                                            </small>
                                        </div>
                                    @elseif($notification->transaction->payment_method === 'online' && $notification->transaction->online_payment_type === 'dine_in')
                                        <div class="alert alert-info mt-2 py-2">
                                            <small>
                                                <i class="fas fa-utensils me-1"></i>
                                                <strong>Bayar Online - Makan di Tempat</strong><br>
                                                Nama: {{ $notification->transaction->payer_name ?: '-' }} |
                                                Meja: {{ $notification->transaction->nomor_meja ?: '-' }}
                                            </small>
                                        </div>
                                    @elseif($notification->transaction->payment_method === 'cod')
                                        <div class="alert alert-warning mt-2 py-2">
                                            <small>
                                                <i class="fas fa-money-bill-wave me-1"></i>
                                                <strong>Bayar di Tempat (COD)</strong><br>
                                                Nama: {{ $notification->transaction->payer_name ?: '-' }} |
                                                Telepon: {{ $notification->transaction->payer_phone ?: '-' }}
                                            </small>
                                        </div>
                                    @endif
                                @endif
                            </div>

                            <div class="ms-3">
                                @if(!$notification->is_read)
                                    <button wire:click="markAsRead({{ $notification->id }})"
                                            class="btn btn-sm btn-outline-success">
                                        <i class="fas fa-check"></i>
                                    </button>
                                @endif

                                @if($notification->transaction)
                                    <a href="{{ route('kasir.order-management') }}"
                                       class="btn btn-sm btn-primary ms-1">
                                        <i class="fas fa-eye"></i> Lihat
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-bell-slash fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Tidak ada notifikasi</h5>
                        <p class="text-muted">Notifikasi pesanan baru akan muncul di sini</p>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($notifications->hasPages())
                <div class="card-footer">
                    {{ $notifications->links() }}
                </div>
            @endif
        </div>
    </div>
</div>

<script>
document.addEventListener('livewire:updated', function () {
    // Auto-scroll to top when new notifications arrive
    if (document.querySelector('.notification-item.bg-light')) {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    }
});
</script>
