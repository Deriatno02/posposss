<div class="page-heading">
    <div class="page-title mb-3">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Dashboard Customer</h3>
                <p class="text-subtitle text-muted">Selamat datang di dashboard pemesanan online</p>
            </div>
        </div>
    </div>

    <div class="container">
        <!-- QRIS Section -->
        <div class="card mb-4">
            <div class="card-header">
                <h5 class="card-title">QRIS Pembayaran</h5>
            </div>
            <div class="card-body text-center">
                <p class="text-muted mb-3">Scan QRIS untuk pembayaran mudah dan cepat</p>
                @if(file_exists(public_path('mazer/assets/static/images/faces/QRIS.jpg')))
                    <img src="{{  asset('mazer/assets/static/images/faces/QRIS.jpg') }}" alt="QRIS" class="img-fluid" style="max-width: 300px;">
                @else
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        QRIS belum tersedia. Silakan hubungi admin.
                    </div>
                @endif
                <div class="mt-3">
                    <small class="text-muted">
                        Instruksi: Buka aplikasi e-wallet Anda, scan QR code di atas, dan lakukan pembayaran sesuai nominal pesanan.
                    </small>
                </div>
            </div>
        </div>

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
            @forelse($products as $product)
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
                            <button wire:click="addToCart({{ $product->id }})" class="btn btn-primary mt-auto">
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

        <!-- Pagination -->
        @if($products->hasPages())
            <div class="d-flex justify-content-center mt-4">
                {{ $products->links() }}
            </div>
        @endif
    </div>
</div>
