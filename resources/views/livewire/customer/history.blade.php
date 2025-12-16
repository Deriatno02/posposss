<div class="page-heading">
    <div class="page-title mb-3">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Riwayat Pesanan</h3>
                <p class="text-subtitle text-muted">Daftar pesanan yang telah Anda buat</p>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="card shadow">
            <div class="card-body">
                @forelse($orders as $order)
                    <div class="card mb-3">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h6 class="mb-0">Order #{{ $order->kode }}</h6>
                            @php
                                $statusLabels = [
                                    'pending' => ['label' => 'Pending', 'class' => 'bg-warning'],
                                    'menunggu_konfirmasi' => ['label' => 'Menunggu Konfirmasi', 'class' => 'bg-info'],
                                    'diproses' => ['label' => 'Diproses', 'class' => 'bg-primary'],
                                    'dikirim' => ['label' => 'Dikirim', 'class' => 'bg-secondary'],
                                    'selesai' => ['label' => 'Selesai', 'class' => 'bg-success'],
                                    'dibatalkan' => ['label' => 'Dibatalkan', 'class' => 'bg-danger'],
                                ];
                                $status = $statusLabels[$order->status] ?? ['label' => 'Unknown', 'class' => 'bg-secondary'];
                            @endphp
                            <span class="badge {{ $status['class'] }}">{{ $status['label'] }}</span>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-8">
                                    <h6>Detail Produk:</h6>
                                    <ul class="list-group list-group-flush">
                                        @foreach($order->transactionDetail as $detail)
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span>{{ $detail->produk->nama }} ({{ $detail->qty }}x)</span>
                                                <span>Rp{{ number_format($detail->subtotal) }}</span>
                                            </li>
                                        @endforeach
                                    </ul>
                                </div>
                                <div class="col-md-4">
                                    <p><strong>Total:</strong> Rp{{ number_format($order->total) }}</p>
                                    <p><strong>Diskon:</strong> Rp{{ number_format($order->diskon) }}</p>
                                    <p><strong>Tanggal:</strong> {{ $order->created_at->format('d M Y H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-5">
                        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Belum ada pesanan</h5>
                        <p class="text-muted">Mulai berbelanja dan buat pesanan pertama Anda</p>
                        <a href="{{ route('customer.order') }}" wire:navigate class="btn btn-primary">Pesan Sekarang</a>
                    </div>
                @endforelse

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
