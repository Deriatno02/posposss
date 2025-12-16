<div>
    <div class="page-heading">
        <div class="page-title">
            <div class="row">
                <div class="col-12 col-md-6 order-md-1 order-last">
                    <h3>Riwayat Transaksi</h3>
                    <p class="text-subtitle text-muted">Kelola dan pantau semua transaksi penjualan</p>
                </div>
            </div>
        </div>
    </div>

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

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon purple me-3">
                            <i class="iconly-boldChart"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold">Total Penjualan</h6>
                            <h6 class="font-extrabold mb-0">Rp {{ number_format($totalPenjualan, 0, ',', '.') }}</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon blue me-3">
                            <i class="iconly-boldActivity"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold">Transaksi Hari Ini</h6>
                            <h6 class="font-extrabold mb-0">{{ $transaksiHariIni }} Transaksi</h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @if(Auth::user()->role === 'kasir')
        <div class="col-md-4">
            <div class="card {{ $pendingOrders > 0 ? 'border-warning' : '' }}">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="stats-icon {{ $pendingOrders > 0 ? 'orange' : 'green' }} me-3">
                            <i class="iconly-boldTime-circle"></i>
                        </div>
                        <div>
                            <h6 class="text-muted font-semibold">Pesanan Menunggu</h6>
                            <h6 class="font-extrabold mb-0 {{ $pendingOrders > 0 ? 'text-warning' : 'text-success' }}">
                                {{ $pendingOrders }} Pesanan
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endif
    </div>

    <!-- Pending Orders Alert -->
    @if(Auth::user()->role === 'kasir' && $pendingOrders > 0)
    <div class="alert alert-warning alert-dismissible fade show" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>
        <strong>{{ $pendingOrders }} pesanan menunggu konfirmasi!</strong>
        Silakan konfirmasi pesanan customer yang belum diproses.
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    @endif

    <!-- Filter Section -->
    <div class="card">
        <div class="card-body">
            <div class="row mb-3">
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Cari Transaksi</label>
                        <input type="text" wire:model.live="search" class="form-control" placeholder="Cari berdasarkan kode transaksi atau kasir...">
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label>Filter Tanggal</label>
                        <select wire:model.live="filterTanggal" class="form-select">
                            <option value="">Semua Waktu</option>
                            <option value="hari_ini">Hari Ini</option>
                            <option value="minggu_ini">Minggu Ini</option>
                            <option value="bulan_ini">Bulan Ini</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Transaction Table -->
            <div class="table-responsive">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Kode Transaksi</th>
                            <th>Tanggal</th>
                            <th>Kasir</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transactions as $transaction)
                            <tr>
                                <td>
                                    <span class="badge bg-primary">{{ $transaction->kode }}</span>
                                </td>
                                <td>{{ $transaction->created_at->format('d/m/Y H:i') }}</td>
                                <td>{{ $transaction->kasir ? $transaction->kasir->name : '-' }}</td>
                                <td class="fw-bold text-success">
                                    Rp {{ number_format($transaction->total, 0, ',', '.') }}
                                </td>
                                <td>
                                    @php
                                        $statusLabels = [
                                            'pending' => ['label' => 'Menunggu Pembayaran', 'class' => 'bg-warning'],
                                            'menunggu_konfirmasi' => ['label' => 'Menunggu Konfirmasi', 'class' => 'bg-info'],
                                            'diproses' => ['label' => 'Pesanan Diterima', 'class' => 'bg-primary'],
                                            'dikirim' => ['label' => 'Pesanan Di antar', 'class' => 'bg-info'],
                                            'selesai' => ['label' => 'Pesanan Diterima Pelanggan', 'class' => 'bg-success'],
                                            'paid' => ['label' => 'Dibayar', 'class' => 'bg-success'],
                                            'failed' => ['label' => 'Gagal', 'class' => 'bg-danger'],
                                            'cancelled' => ['label' => 'Dibatalkan', 'class' => 'bg-danger'],
                                            'expired' => ['label' => 'Kadaluarsa', 'class' => 'bg-secondary'],
                                        ];
                                        $status = $statusLabels[$transaction->status] ?? ['label' => 'Unknown', 'class' => 'bg-secondary'];
                                    @endphp
                                    <span class="badge {{ $status['class'] }}">{{ $status['label'] }}</span>
                                </td>
                                <td>
                                    @if(Auth::user()->role === 'kasir')
                                        @php
                                            $nextStatus = $this->getNextStatus($transaction->kode, $transaction->status);
                                        @endphp
                                        @if($nextStatus)
                                            <button wire:click="ubahStatus({{ $transaction->id }}, '{{ $nextStatus }}')"
                                                    wire:confirm="Konfirmasi perubahan status?"
                                                    class="btn btn-sm btn-primary">
                                                @if(str_starts_with($transaction->kode, 'ORDER-'))
                                                    @switch($nextStatus)
                                                        @case('diproses')
                                                            Konfirmasi Pesanan
                                                            @break
                                                        @case('dikirim')
                                                            Antar Pesanan
                                                            @break
                                                        @case('selesai')
                                                            Pesanan Diterima
                                                            @break
                                                    @endswitch
                                                @elseif(str_starts_with($transaction->kode, 'TRX-'))
                                                    @switch($nextStatus)
                                                        @case('selesai')
                                                            Selesai
                                                            @break
                                                    @endswitch
                                                @endif
                                            </button>
                                        @endif
                                        <button class="btn btn-info btn-sm ms-1" data-bs-toggle="modal" data-bs-target="#detail{{ $transaction->id }}">
                                            <i class="fas fa-eye"></i> Detail
                                        </button>
                                        @if($transaction->status !== 'selesai')
                                            <button wire:click="hapusTransaksi({{ $transaction->id }})"
                                                    wire:confirm="Apakah Anda yakin ingin menghapus riwayat transaksi ini? Tindakan ini tidak dapat dibatalkan."
                                                    class="btn btn-danger btn-sm ms-1">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>
                                        @endif
                                    @else
                                        <button class="btn btn-info btn-sm" data-bs-toggle="modal" data-bs-target="#detail{{ $transaction->id }}">
                                            <i class="fas fa-eye"></i> Detail
                                        </button>
                                    @endif
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4">
                                    <div class="text-muted">
                                        <i class="bi bi-inbox" style="font-size: 2rem;"></i>
                                        <p class="mt-2">Tidak ada transaksi ditemukan</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-center mt-3">
                {{ $transactions->links() }}
            </div>
        </div>
    </div>

    @foreach ($transactions as $item)
        <div class="modal fade text-left" id="detail{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-scrollable" role="document">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title" id="myModalLabel1">Detail Transaksi</h5>
                        <button type="button" class="close rounded-pill" data-bs-dismiss="modal" aria-label="Close">
                            x
                        </button>
                    </div>
                    <div class="modal-body">
                        <div class="alert alert-primary">
                            <h5 class="alert-heading mb-2">Informasi Transaksi</h5>
                            <div class="row">
                                <div class="col-md-6">
                                    <strong>Kode Transaksi:</strong><br>
                                    <span class="badge bg-primary">{{ $item->kode }}</span>
                                </div>
                                <div class="col-md-6">
                                    <strong>Tanggal & Waktu:</strong>{{ date('d m Y H:i', strtotime($item->created_at)) }}<br>
                                    <span></span>
                                </div>
                                <div class="col-md-6 mt-2">
                                    <strong>Kasir:</strong>{{ $item->kasir ? $item->kasir->name : '-' }}<br>
                                    <span id="modal-kasir"></span>
                                </div>
                                <div class="col-md-6 mt-2">
                                    <strong>Total Transaksi:</strong><br>
                                    <span class="fw-bold text-light fs-5" id="modal-total">{{ $item->total }}</span>
                                </div>
                                <div class="col-md-6 mt-2">
                                    <strong>Metode Pembayaran:</strong><br>
                                    <span class="badge bg-info">
                                        @if(str_starts_with($item->kode, 'TRX-'))
                                            Langsung
                                        @else
                                            {{ ucfirst($item->payment_method ?? 'N/A') }}
                                        @endif
                                    </span>
                                </div>
                                @if(str_starts_with($item->kode, 'TRX-'))
                                    <div class="col-md-6 mt-2">
                                        <strong>Nama Pelanggan:</strong><br>
                                        <span class="badge bg-primary">{{ $item->nama_pelanggan ?: '-' }}</span>
                                    </div>
                                    <div class="col-md-6 mt-2">
                                        <strong>Nomor Meja:</strong><br>
                                        <span class="badge bg-secondary">{{ $item->nomor_meja ?: '-' }}</span>
                                    </div>
                                @elseif($item->nomor_meja)
                                    <div class="col-md-6 mt-2">
                                        <strong>Nomor Meja:</strong><br>
                                        <span class="badge bg-secondary">{{ $item->nomor_meja }}</span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- Payment Method Details -->
                        @if(str_starts_with($item->kode, 'ORDER-'))
                            <div class="card mt-3">
                                <div class="card-header">
                                    <h5 class="card-title mb-0">Detail Pembayaran Customer</h5>
                                </div>
                                <div class="card-body">
                                    <!-- Radio Button Selection Result -->
                                    <div class="alert alert-primary mb-3">
                                        <h6><i class="fas fa-check-circle me-2"></i>Metode Pembayaran yang Dipilih:</h6>
                                        @if($item->payment_method === 'online' && $item->online_payment_type === 'transfer')
                                            <strong>✅ Bayar Online - Upload Bukti Transfer</strong>
                                        @elseif($item->payment_method === 'online' && $item->online_payment_type === 'dine_in')
                                            <strong>✅ Bayar Online - Makan di Tempat</strong>
                                        @elseif($item->payment_method === 'cod')
                                            <strong>✅ Bayar di Tempat (COD)</strong>
                                        @else
                                            <strong>{{ ucfirst($item->payment_method ?? 'Tidak diketahui') }}</strong>
                                        @endif
                                    </div>

                                    <!-- Payment Method Specific Data -->
                                    @if($item->payment_method === 'online' && $item->online_payment_type === 'transfer')
                                        <!-- Bayar Online - Upload Bukti Transfer -->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label><strong>Nama Lengkap</strong></label>
                                                    <p class="form-control-plaintext">{{ $item->payer_name ?: '-' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label><strong>Nomor Telepon</strong></label>
                                                    <p class="form-control-plaintext">{{ $item->payer_phone ?: '-' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label><strong>Alamat Lengkap</strong></label>
                                                    <p class="form-control-plaintext">{{ $item->payer_address ?: '-' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label><strong>Link WhatsApp</strong></label>
                                                    <p class="form-control-plaintext">
                                                        @if($item->whatsapp_link)
                                                            <a href="{{ $item->whatsapp_link }}" target="_blank" class="text-primary">{{ $item->whatsapp_link }}</a>
                                                        @else
                                                            -
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label><strong>Bukti Transfer</strong></label>
                                                    @if($item->bukti_transfer)
                                                        <div class="mt-2">
                                                            <img src="{{ Storage::url($item->bukti_transfer) }}" alt="Bukti Transfer" class="img-fluid rounded border" style="max-width: 300px;">
                                                        </div>
                                                    @else
                                                        <p class="form-control-plaintext text-muted">Belum upload bukti transfer</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($item->payment_method === 'online' && $item->online_payment_type === 'dine_in')
                                        <!-- Bayar Online - Makan di Tempat -->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label><strong>Nama Lengkap</strong></label>
                                                    <p class="form-control-plaintext">{{ $item->payer_name ?: '-' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label><strong>Nomor Meja</strong></label>
                                                    <p class="form-control-plaintext">{{ $item->nomor_meja ?: '-' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label><strong>Link WhatsApp</strong></label>
                                                    <p class="form-control-plaintext">
                                                        @if($item->whatsapp_link)
                                                            <a href="{{ $item->whatsapp_link }}" target="_blank" class="text-primary">{{ $item->whatsapp_link }}</a>
                                                        @else
                                                            -
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label><strong>Bukti Transfer</strong></label>
                                                    @if($item->bukti_transfer)
                                                        <div class="mt-2">
                                                            <img src="{{ Storage::url($item->bukti_transfer) }}" alt="Bukti Transfer" class="img-fluid rounded border" style="max-width: 300px;">
                                                        </div>
                                                    @else
                                                        <p class="form-control-plaintext text-muted">Belum upload bukti transfer</p>
                                                    @endif
                                                </div>
                                            </div>
                                        </div>
                                    @elseif($item->payment_method === 'cod')
                                        <!-- Bayar di Tempat (COD) -->
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label><strong>Nama Lengkap</strong></label>
                                                    <p class="form-control-plaintext">{{ $item->payer_name ?: '-' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label><strong>Nomor Telepon</strong></label>
                                                    <p class="form-control-plaintext">{{ $item->payer_phone ?: '-' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label><strong>Alamat Lengkap</strong></label>
                                                    <p class="form-control-plaintext">{{ $item->payer_address ?: '-' }}</p>
                                                </div>
                                            </div>
                                            <div class="col-md-12">
                                                <div class="form-group">
                                                    <label><strong>Link WhatsApp</strong></label>
                                                    <p class="form-control-plaintext">
                                                        @if($item->whatsapp_link)
                                                            <a href="{{ $item->whatsapp_link }}" target="_blank" class="text-primary">{{ $item->whatsapp_link }}</a>
                                                        @else
                                                            -
                                                        @endif
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- Detail Produk -->
                        <div class="card">
                            <div class="card-header">
                                <h5 class="card-title mb-0">Detail Produk</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>Nama Produk</th>
                                                <th>Harga Satuan</th>
                                                <th>Quantity</th>
                                                <th>Subtotal</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach ($item->transactionDetail as $detail)
                                                <tr>
                                                    <td>{{ $loop->iteration }}</td>
                                                    <td>{{ $detail->produk->nama }}</td>
                                                    <td>{{ $detail->produk->harga_jual }}</td>
                                                    <td>{{ $detail->qty }}</td>
                                                    <td>{{ $detail->subtotal }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                        <tfoot>
                                            <tr class="table-primary">
                                                <td colspan="4" class="fw-bold text-end">TOTAL KESELURUHAN: Rp {{ number_format($item->total) }}</td>
                                                <td class="fw-bold fs-6 text-success" id="modal-grand-total"></td>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn" data-bs-dismiss="modal">
                        <i class="bx bx-x d-block d-sm-none"></i>
                        <span class="d-none d-sm-block">Tutup</span>
                    </button>
                </div>
            </div>
        </div>
    @endforeach

</div>
