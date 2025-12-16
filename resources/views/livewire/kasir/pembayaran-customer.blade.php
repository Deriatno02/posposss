<div class="page-heading">
    <div class="page-title mb-3">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Manajemen Pembayaran Customer</h3>
                <p class="text-subtitle text-muted">Kelola pembayaran dan detail pesanan customer</p>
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
                        <input type="text" wire:model.live.debounce.300ms="search" class="form-control" placeholder="Cari kode transaksi atau nama customer...">
                    </div>
                    <div class="col-md-4">
                        <select wire:model.live="filterStatus" class="form-select">
                            <option value="">Semua Status</option>
                            <option value="pending">Pending</option>
                            <option value="menunggu_konfirmasi">Menunggu Konfirmasi</option>
                            <option value="diproses">Diproses</option>
                            <option value="dikirim">Dikirim</option>
                            <option value="selesai">Selesai</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        @if($search || $filterStatus)
                            <button wire:click="resetFilters" class="btn btn-secondary w-100">Reset</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Transactions Table -->
        <div class="card">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-striped table-hover">
                        <thead class="table-dark">
                            <tr>
                                <th>ID Transaksi</th>
                                <th>Nama Customer</th>
                                <th>Metode Bayar</th>
                                <th>Sub-Metode</th>
                                <th>Nama Lengkap</th>
                                <th>Nomor Telepon</th>
                                <th>Alamat Lengkap</th>
                                <th>Nomor Meja</th>
                                <th>Bukti Transfer</th>
                                <th>Status</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($transactions as $transaction)
                                <tr>
                                    <td>
                                        <strong>{{ $transaction->kode }}</strong>
                                        <br><small class="text-muted">{{ $transaction->created_at->format('d/m/Y H:i') }}</small>
                                    </td>
                                    <td>{{ $transaction->customer->name ?? 'N/A' }}</td>
                                    <td>
                                        @if($transaction->payment_method === 'online')
                                            <span class="badge bg-primary">Online</span>
                                        @elseif($transaction->payment_method === 'cod')
                                            <span class="badge bg-warning">COD</span>
                                        @else
                                            {{ $transaction->payment_method ?? '-' }}
                                        @endif
                                    </td>
                                    <td>
                                        @if($transaction->payment_method === 'online')
                                            @if($transaction->online_payment_type === 'transfer')
                                                Upload Bukti Transfer
                                            @elseif($transaction->online_payment_type === 'dine_in')
                                                Makan di Tempat
                                            @else
                                                -
                                            @endif
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>{{ $transaction->payer_name ?? '-' }}</td>
                                    <td>{{ $transaction->payer_phone ?? '-' }}</td>
                                    <td>{{ $transaction->payer_address ?? '-' }}</td>
                                    <td>{{ $transaction->nomor_meja ?? '-' }}</td>
                                    <td>
                                        @if($transaction->bukti_transfer)
                                            <a href="{{ Storage::url($transaction->bukti_transfer) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-image"></i> Lihat
                                            </a>
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td>
                                        @switch($transaction->status)
                                            @case('pending')
                                                <span class="badge bg-secondary">Pending</span>
                                                @break
                                            @case('menunggu_konfirmasi')
                                                <span class="badge bg-warning">Menunggu Konfirmasi</span>
                                                @break
                                            @case('diproses')
                                                <span class="badge bg-info">Diproses</span>
                                                @break
                                            @case('dikirim')
                                                <span class="badge bg-primary">Dikirim</span>
                                                @break
                                            @case('selesai')
                                                <span class="badge bg-success">Selesai</span>
                                                @break
                                            @default
                                                <span class="badge bg-secondary">{{ $transaction->status }}</span>
                                        @endswitch
                                    </td>
                                    <td>
                                        <div class="btn-group-vertical" role="group">
                                            <!-- Status Change Buttons -->
                                            @if($transaction->status === 'menunggu_konfirmasi')
                                                <button wire:click="ubahStatus({{ $transaction->id }}, 'diproses')"
                                                        wire:confirm="Ubah status ke Diproses?"
                                                        class="btn btn-success btn-sm mb-1">
                                                    <i class="fas fa-play"></i> Proses
                                                </button>
                                            @elseif($transaction->status === 'diproses')
                                                <button wire:click="ubahStatus({{ $transaction->id }}, 'dikirim')"
                                                        wire:confirm="Ubah status ke Dikirim?"
                                                        class="btn btn-primary btn-sm mb-1">
                                                    <i class="fas fa-truck"></i> Kirim
                                                </button>
                                            @elseif($transaction->status === 'dikirim')
                                                <button wire:click="ubahStatus({{ $transaction->id }}, 'selesai')"
                                                        wire:confirm="Ubah status ke Selesai?"
                                                        class="btn btn-success btn-sm mb-1">
                                                    <i class="fas fa-check"></i> Selesai
                                                </button>
                                            @endif

                                            <!-- View Product Details Button -->
                                            <button wire:click="lihatDetailProduk({{ $transaction->id }})"
                                                    class="btn btn-info btn-sm">
                                                <i class="fas fa-eye"></i> Detail Produk
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="11" class="text-center text-muted py-4">
                                        <i class="fas fa-shopping-cart fa-3x mb-3"></i>
                                        <h5>Tidak ada transaksi ditemukan</h5>
                                        <p>Coba ubah kriteria pencarian atau filter</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($transactions->hasPages())
                    <div class="d-flex justify-content-center mt-4">
                        {{ $transactions->links() }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Product Detail Modal -->
    <div class="modal fade" id="productDetailModal" tabindex="-1" wire:ignore.self>
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        Detail Produk - {{ $selectedTransaction ? $selectedTransaction->kode : '' }}
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    @if($selectedTransaction)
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
                                    @foreach($selectedTransaction->transactionDetail as $detail)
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
                                        <th>Rp {{ number_format($selectedTransaction->total, 0, ',', '.') }}</th>
                                    </tr>
                                    @if($selectedTransaction->diskon > 0)
                                        <tr>
                                            <th colspan="3">Diskon</th>
                                            <th>Rp {{ number_format($selectedTransaction->diskon, 0, ',', '.') }}</th>
                                        </tr>
                                    @endif
                                </tfoot>
                            </table>
                        </div>
                    @else
                        <p class="text-center text-muted">Pilih transaksi untuk melihat detail produk.</p>
                    @endif
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
    <script>
        document.addEventListener('livewire:loaded', () => {
            Livewire.on('open-product-detail-modal', () => {
                const modal = new bootstrap.Modal(document.getElementById('productDetailModal'));
                modal.show();
            });
        });
    </script>
    @endpush
</div>
