<div class="page-heading">
    <div class="page-title mb-3">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Manajemen Pesanan Customer</h3>
                <p class="text-subtitle text-muted">Kelola pesanan customer dan konfirmasi status</p>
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

        <!-- Search and Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" wire:model.live.debounce.300ms="search" class="form-control" placeholder="Cari kode pesanan atau nama customer...">
                    </div>
                    <div class="col-md-4">
                        <select wire:model.live="filterStatus" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="menunggu_konfirmasi">Menunggu Konfirmasi</option>
                            <option value="diproses">Diproses</option>
                            <option value="completed">Selesai</option>
                            <option value="cancelled">Dibatalkan</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        @if($search || $filterStatus)
                            <button wire:click="$set('search', ''); $set('filterStatus', '')" class="btn btn-secondary w-100">Reset</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>Kode Pesanan</th>
                                <th>Customer</th>
                                <th>Total</th>
                                <th>Status</th>
                                <th>Tanggal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($orders as $order)
                                <tr>
                                    <td>
                                        <strong>{{ $order->kode }}</strong>
                                        @if($order->bukti_transfer)
                                            <br><small class="text-muted">Bukti Transfer: <a href="{{ Storage::url($order->bukti_transfer) }}" target="_blank">Lihat</a></small>
                                        @endif
                                        @if($order->nomor_meja)
                                            <br><small class="text-muted">Meja: {{ $order->nomor_meja }}</small>
                                        @endif
                                    </td>
                                    <td>
                                        {{ $order->customer->name ?? 'N/A' }}
                                        @if($order->customer && $order->customer->email)
                                            <br><small class="text-muted">{{ $order->customer->email }}</small>
                                        @endif
                                    </td>
                                    <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                                    <td>
                                        @switch($order->status)
                                            @case('menunggu_konfirmasi')
                                                <span class="badge bg-warning">Menunggu Konfirmasi</span>
                                                @break
                                            @case('diproses')
                                                <span class="badge bg-info">Diproses</span>
                                                @break
                                            @case('completed')
                                                <span class="badge bg-success">Selesai</span>
                                                @break
                                            @case('cancelled')
                                                <span class="badge bg-danger">Dibatalkan</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ $order->status }}</span>
                                        @endswitch
                                    </td>
                                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            @if($order->status === 'menunggu_konfirmasi')
                                                <button wire:click="confirmOrder({{ $order->id }})"
                                                        wire:confirm="Konfirmasi pesanan {{ $order->kode }}?"
                                                        class="btn btn-success btn-sm">
                                                    <i class="fas fa-check"></i> Konfirmasi
                                                </button>
                                                <button wire:click="cancelOrder({{ $order->id }})"
                                                        wire:confirm="Batalkan pesanan {{ $order->kode }}?"
                                                        class="btn btn-danger btn-sm">
                                                    <i class="fas fa-times"></i> Batal
                                                </button>
                                            @elseif($order->status === 'diproses')
                                                <button wire:click="completeOrder({{ $order->id }})"
                                                        wire:confirm="Selesaikan pesanan {{ $order->kode }}?"
                                                        class="btn btn-primary btn-sm">
                                                    <i class="fas fa-check-circle"></i> Selesai
                                                </button>
                                                <button wire:click="cancelOrder({{ $order->id }})"
                                                        wire:confirm="Batalkan pesanan {{ $order->kode }}?"
                                                        class="btn btn-danger btn-sm">
                                                    <i class="fas fa-times"></i> Batal
                                                </button>
                                            @endif
                                        </div>

                                        <!-- Detail Modal Trigger -->
                                        <button class="btn btn-info btn-sm ms-1" data-bs-toggle="modal" data-bs-target="#orderDetailModal{{ $order->id }}">
                                            <i class="fas fa-eye"></i> Detail
                                        </button>
                                    </td>
                                </tr>

                                <!-- Order Detail Modal -->
                                <div class="modal fade" id="orderDetailModal{{ $order->id }}" tabindex="-1">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">Detail Pesanan {{ $order->kode }}</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="row mb-3">
                                                    <div class="col-md-6">
                                                        <h6>Informasi Customer</h6>
                                                        <p><strong>Nama:</strong> {{ $order->customer->name ?? 'N/A' }}</p>
                                                        <p><strong>Email:</strong> {{ $order->customer->email ?? 'N/A' }}</p>
                                                        <p><strong>Status:</strong>
                                                            @switch($order->status)
                                                                @case('menunggu_konfirmasi')
                                                                    <span class="badge bg-warning">Menunggu Konfirmasi</span>
                                                                    @break
                                                                @case('diproses')
                                                                    <span class="badge bg-info">Diproses</span>
                                                                    @break
                                                                @case('completed')
                                                                    <span class="badge bg-success">Selesai</span>
                                                                    @break
                                                                @case('cancelled')
                                                                    <span class="badge bg-danger">Dibatalkan</span>
                                                                    @break
                                                            @endswitch
                                                        </p>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <h6>Informasi Pesanan</h6>
                                                        <p><strong>Kode:</strong> {{ $order->kode }}</p>
                                                        <p><strong>Tanggal:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                                                        <p><strong>Metode Pembayaran:</strong>
                                                            @if($order->payment_method === 'online' && $order->online_payment_type === 'transfer')
                                                                <span class="badge bg-primary">Bayar Online - Upload Bukti Transfer</span>
                                                            @elseif($order->payment_method === 'online' && $order->online_payment_type === 'dine_in')
                                                                <span class="badge bg-info">Bayar Online - Makan di Tempat</span>
                                                            @elseif($order->payment_method === 'cod')
                                                                <span class="badge bg-warning">Bayar di Tempat (COD)</span>
                                                            @else
                                                                {{ $order->payment_method ?? 'N/A' }}
                                                            @endif
                                                        </p>
                                                        @if($order->nomor_meja)
                                                            <p><strong>Nomor Meja:</strong> {{ $order->nomor_meja }}</p>
                                                        @endif
                                                    </div>
                                                </div>

                                                <h6>Detail Produk</h6>
                                                <div class="table-responsive">
                                                    <table class="table table-sm">
                                                        <thead>
                                                            <tr>
                                                                <th>Produk</th>
                                                                <th>Qty</th>
                                                                <th>Harga</th>
                                                                <th>Subtotal</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            @foreach($order->transactionDetail as $detail)
                                                                <tr>
                                                                    <td>{{ $detail->produk->nama ?? 'Produk tidak ditemukan' }}</td>
                                                                    <td>{{ $detail->qty }}</td>
                                                                    <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                                                    <td>Rp {{ number_format($detail->qty * $detail->harga, 0, ',', '.') }}</td>
                                                                </tr>
                                                            @endforeach
                                                        </tbody>
                                                        <tfoot>
                                                            <tr>
                                                                <th colspan="3">Total</th>
                                                                <th>Rp {{ number_format($order->total, 0, ',', '.') }}</th>
                                                            </tr>
                                                            @if($order->diskon > 0)
                                                                <tr>
                                                                    <th colspan="3">Diskon</th>
                                                                    <th>Rp {{ number_format($order->diskon, 0, ',', '.') }}</th>
                                                                </tr>
                                                            @endif
                                                        </tfoot>
                                                    </table>
                                                </div>

                                                @if($order->bukti_transfer)
                                                    <div class="mt-3">
                                                        <h6>Bukti Transfer</h6>
                                                        <img src="{{ Storage::url($order->bukti_transfer) }}" alt="Bukti Transfer" class="img-fluid" style="max-width: 300px;">
                                                    </div>
                                                @endif
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">
                                        <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                                        <h5>Tidak ada pesanan ditemukan</h5>
                                        <p>Coba ubah kriteria pencarian atau filter</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($orders->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
