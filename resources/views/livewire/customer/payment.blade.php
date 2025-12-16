<div>
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Pembayaran Pesanan</h3>
                    <p class="text-subtitle text-muted">Lengkapi pembayaran untuk menyelesaikan pesanan Anda</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Detail Pesanan</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-6">
                            <strong>Kode Pesanan:</strong><br>
                            <span class="badge bg-primary">{{ $transaction->kode }}</span>
                        </div>
                        <div class="col-md-6">
                            <strong>Tanggal:</strong><br>
                            {{ $transaction->created_at->format('d/m/Y H:i') }}
                        </div>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Produk</th>
                                    <th>Harga</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($transaction->transactionDetail as $detail)
                                    <tr>
                                        <td>{{ $detail->produk->nama }}</td>
                                        <td>Rp {{ number_format($detail->harga, 0, ',', '.') }}</td>
                                        <td>{{ $detail->qty }}</td>
                                        <td>Rp {{ number_format($detail->subtotal, 0, ',', '.') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr>
                                    <td colspan="3" class="text-end"><strong>Total:</strong></td>
                                    <td><strong>Rp {{ number_format($transaction->total, 0, ',', '.') }}</strong></td>
                                </tr>
                                @if($transaction->diskon > 0)
                                    <tr>
                                        <td colspan="3" class="text-end"><strong>Diskon:</strong></td>
                                        <td><strong>-Rp {{ number_format($transaction->diskon, 0, ',', '.') }}</strong></td>
                                    </tr>
                                    <tr class="table-primary">
                                        <td colspan="3" class="text-end"><strong>Total Bayar:</strong></td>
                                        <td><strong>Rp {{ number_format($transaction->total - $transaction->diskon, 0, ',', '.') }}</strong></td>
                                    </tr>
                                @endif
                            </tfoot>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Status Pembayaran</h5>
                </div>
                <div class="card-body">
                    <div class="mb-3">
                        <span class="badge
                            @if($transaction->status == 'pending') bg-warning
                            @elseif($transaction->status == 'paid') bg-success
                            @elseif($transaction->status == 'failed') bg-danger
                            @elseif($transaction->status == 'expired') bg-secondary
                            @else bg-info
                            @endif">
                            @switch($transaction->status)
                                @case('pending')
                                    Menunggu Pembayaran
                                    @break
                                @case('paid')
                                    Sudah Dibayar
                                    @break
                                @case('failed')
                                    Pembayaran Gagal
                                    @break
                                @case('expired')
                                    Kadaluarsa
                                    @break
                                @case('cancelled')
                                    Dibatalkan
                                    @break
                                @default
                                    Status Tidak Diketahui
                            @endswitch
                        </span>
                    </div>

                    @if($transaction->status == 'pending' && $snapToken)
                        <div id="payment-form" class="mb-3"></div>
                        <button id="pay-button" class="btn btn-primary w-100">
                            <i class="bi bi-credit-card"></i> Bayar Sekarang
                        </button>
                    @elseif($transaction->status == 'paid')
                        <div class="alert alert-success">
                            <i class="bi bi-check-circle"></i> Pembayaran berhasil! Pesanan Anda sedang diproses.
                        </div>
                        <a href="{{ route('customer.history') }}" class="btn btn-outline-primary w-100">
                            Lihat Riwayat Pesanan
                        </a>
                    @else
                        <div class="alert alert-warning">
                            <i class="bi bi-exclamation-triangle"></i> Status pembayaran: {{ ucfirst($transaction->status) }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    @if($transaction->payment_method === 'online')
        @if($transaction->status == 'pending' && $snapToken)
            <script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ config('midtrans.client_key') }}"></script>
            <script>
                document.addEventListener('livewire:init', function() {
                    const payButton = document.getElementById('pay-button');
                    const snapToken = '{{ $snapToken }}';

                    payButton.addEventListener('click', function() {
                        snap.pay(snapToken, {
                            onSuccess: function(result) {
                                console.log('Payment success:', result);
                                window.location.href = '{{ route("customer.history") }}';
                            },
                            onPending: function(result) {
                                console.log('Payment pending:', result);
                                window.location.reload();
                            },
                            onError: function(result) {
                                console.log('Payment error:', result);
                                alert('Pembayaran gagal: ' + result.status_message);
                            },
                            onClose: function() {
                                console.log('Payment popup closed');
                            }
                        });
                    });
                });
            </script>
        @endif
    @else
        <div class="alert alert-info">
            <i class="bi bi-info-circle"></i> Anda memilih metode bayar di tempat. Silakan bayar saat pesanan diterima.
        </div>
    @endif
</div>
