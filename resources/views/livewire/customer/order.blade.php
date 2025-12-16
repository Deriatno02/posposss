<div class="page-heading">
    <div class="page-title mb-3">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Pesan</h3>
                <p class="text-subtitle text-muted">Pilih produk dan buat pesanan Anda</p>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- Search and Filter -->
        <div class="card mb-4">
            <div class="card-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <input type="text" wire:model.live.debounce.300ms="search" class="form-control" placeholder="Cari produk...">
                    </div>
                    <div class="col-md-4">
                        <select wire:model.live="selectedCategory" class="form-select">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-2">
                        @if($search || $selectedCategory)
                            <button wire:click="clearSearch" class="btn btn-secondary w-100">Reset</button>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row">
            @forelse($barang as $product)
                <div class="col-6 col-md-4 col-lg-3 mb-4">
                    <div class="card h-100 shadow-sm">
                        <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 200px;">
                            @if($product->foto)
                                <img src="{{ Storage::url($product->foto) }}" alt="{{ $product->nama }}" class="img-fluid rounded" style="max-height: 180px;">
                            @else
                                <div class="text-center text-muted">
                                    <i class="fas fa-image fa-3x mb-2"></i>
                                    <p>Tidak ada gambar</p>
                                </div>
                            @endif
                        </div>
                        <div class="card-body d-flex flex-column">
                            <h6 class="card-title text-truncate">{{ $product->nama }}</h6>
                            <p class="text-primary fw-bold mb-2">Rp {{ number_format($product->harga_jual, 0, ',', '.') }}</p>
                            <p class="text-muted small mb-3">Stok: {{ $product->stok }}</p>
                            <button wire:click="tambahProduk({{ $product->id }})" class="btn btn-primary mt-auto">
                                <i class="fas fa-cart-plus me-1"></i>Tambah ke Keranjang
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="text-center py-5">
                        <i class="fas fa-search fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">Produk tidak ditemukan</h5>
                        <p class="text-muted">Coba ubah kata kunci pencarian atau filter kategori</p>
                    </div>
                </div>
            @endforelse
        </div>

        <!-- Cart -->
        <div class="card shadow mt-4">
            <div class="card-body">
                @if(session()->has('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                @if(session()->has('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif

                <h4>Keranjang</h4>
                <div class="table-responsive">
                    <table class="table table-bordered align-middle">
                        <thead>
                            <tr>
                                <th>Nama</th>
                                <th>Qty</th>
                                <th>Harga</th>
                                <th>Subtotal</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($keranjang as $item)
                                <tr>
                                    <td>{{ $item['nama'] }}</td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <button wire:click="kurangiQty({{ $item['id'] }})" class="btn btn-sm btn-light me-1">-</button>
                                            <span class="px-2">{{ $item['qty'] }}</span>
                                            <button wire:click="tambahQty({{ $item['id'] }})" class="btn btn-sm btn-light ms-1">+</button>
                                        </div>
                                    </td>
                                    <td>Rp{{ number_format($item['harga']) }}</td>
                                    <td>Rp{{ number_format($item['subtotal']) }}</td>
                                    <td>
                                        <button wire:click="kurangiQty({{ $item['id'] }})" class="btn btn-danger btn-sm">Hapus</button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted"><em>Keranjang kosong</em></td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <h5>Total: Rp{{ number_format($total) }}</h5>
                <h6>Diskon: Rp{{ number_format($diskon) }}</h6>

                <div class="mb-3">
                    <label class="form-label">Metode Pembayaran</label>
                    <div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" wire:model.live="paymentMethod" id="paymentOnline" value="online" checked>
                            <label class="form-check-label" for="paymentOnline">Bayar Online</label>
                        </div>
                        <div class="form-check form-check-inline">
                            <input class="form-check-input" type="radio" wire:model.live="paymentMethod" id="paymentCOD" value="cod">
                            <label class="form-check-label" for="paymentCOD">Bayar di Tempat</label>
                        </div>
                    </div>
                </div>

                @if($paymentMethod === 'online')
                    <div class="mb-3">
                        <label class="form-label">Pilih Metode Pembayaran Online</label>
                        <div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" wire:model.live="onlinePaymentType" id="transfer" value="transfer" checked>
                                <label class="form-check-label" for="transfer">Upload Bukti Transfer</label>
                            </div>
                            <div class="form-check form-check-inline">
                                <input class="form-check-input" type="radio" wire:model.live="onlinePaymentType" id="dine_in" value="dine_in">
                                <label class="form-check-label" for="dine_in">Makan di Tempat</label>
                            </div>
                        </div>
                        <!-- Debug: Current onlinePaymentType value -->
                        <small class="text-muted">Debug: Current payment type: {{ $onlinePaymentType }}</small>
                    </div>

                    @if($onlinePaymentType === 'transfer')
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" wire:model="payer_name" class="form-control" placeholder="Masukkan nama lengkap">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor Telepon</label>
                                <input type="text" wire:model="payer_phone" class="form-control" placeholder="Masukkan nomor telepon">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea wire:model="payer_address" class="form-control" rows="3" placeholder="Masukkan alamat lengkap"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Link WhatsApp (wa.me)</label>
                            <input type="url" wire:model="whatsapp_link" class="form-control" placeholder="https://wa.me/628xxxxxxxxx">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload Bukti Transfer</label>
                            <input type="file" wire:model="buktiTransfer" class="form-control" accept="image/*">
                            @if($buktiTransfer)
                                <small class="text-muted">File dipilih: {{ $buktiTransfer->getClientOriginalName() }}</small>
                            @endif
                        </div>
                    @elseif($onlinePaymentType === 'dine_in')
                        <div class="mb-3">
                            <label class="form-label">Nama Lengkap</label>
                            <input type="text" wire:model="payer_name" class="form-control" placeholder="Masukkan nama lengkap">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Nomor Meja</label>
                            <input type="number" wire:model="nomorMeja" class="form-control" placeholder="Masukkan nomor meja">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Link WhatsApp (wa.me)</label>
                            <input type="url" wire:model="whatsapp_link" class="form-control" placeholder="https://wa.me/628xxxxxxxxx">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Upload Bukti Transfer</label>
                            <input type="file" wire:model="buktiTransfer" class="form-control" accept="image/*" key="bukti-transfer-dinein-{{ $buktiKey }}">
                            @if($buktiTransfer)
                                <small class="text-muted">File dipilih: {{ $buktiTransfer->getClientOriginalName() }}</small>
                            @endif
                        </div>
                    @endif
                @elseif($paymentMethod === 'cod')
                    <div class="mb-3">
                        <label class="form-label">Informasi Pemesan</label>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nama Lengkap</label>
                                <input type="text" wire:model="payer_name" class="form-control" placeholder="Masukkan nama lengkap">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">Nomor Telepon</label>
                                <input type="text" wire:model="payer_phone" class="form-control" placeholder="Masukkan nomor telepon">
                            </div>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Alamat</label>
                            <textarea wire:model="payer_address" class="form-control" rows="3" placeholder="Masukkan alamat lengkap"></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Link WhatsApp (wa.me)</label>
                            <input type="url" wire:model="whatsapp_link" class="form-control" placeholder="https://wa.me/628xxxxxxxxx">
                        </div>
                    </div>
                @endif

                <button wire:click="placeOrder" class="btn btn-success mt-3" @disabled(empty($keranjang))>
                    @if($paymentMethod === 'cod')
                        Pesan Sekarang (COD)
                    @elseif($onlinePaymentType === 'dine_in')
                        Pesan Sekarang (Makan di Tempat)
                    @else
                        Pesan Sekarang
                    @endif
                </button>
            </div>
        </div>
    </div>

    <!-- Modal removed as per user request - transaction details now only shown to cashier -->
</div>
