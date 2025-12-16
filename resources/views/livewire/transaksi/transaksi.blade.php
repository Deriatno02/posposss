    <div class="page-heading">

    <div class="page-title mb-3">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                {{-- Judul Halaman --}}
                <h3>Transaksi</h3>

                {{-- Subjudul --}}
                <p class="text-subtitle text-muted">Transaksi menggunakan barcode atau input manual.</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                {{-- Breadcumb --}}
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Transaksi</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="container">
        <div class="row">

            {{-- Kolom kiri --}}
            <div class="col-md-6 mb-4">
                <div class="card shadow">
                    <div class="card-body">
                        <h4 class="mb-3">Scan Produk</h4>

                        <div id="reader" class="border rounded p-3 mb-3" wire:ignore></div>

                        <script src="https://unpkg.com/html5-qrcode"></script>
                        <script>
                            // Variable global untuk menyimpan instance scanner
                            let scanner = null;
                            // Flag untuk mencegah scan berulang
                            let canScan = true;
                            // Flag untuk mencegah inisialisasi berulang
                            let isInitializing = false;
                            // Flag untuk tracking apakah scanner sudah diinisialisasi
                            let scannerInitialized = false;

                            // Callback ketika QR/barcode berhasil di-scan
                            function onScanSuccess(decodedText) {
                                if (!canScan) return; // Cegah scan berulang
                                canScan = false; // Disable scanning sementara

                                // Kirim hasil scan ke method Livewire tanpa menutup scanner
                                @this.call('barcodeScanned', decodedText);

                                // Re-enable scanning setelah delay singkat untuk mencegah scan berulang dari kode yang sama
                                setTimeout(() => {
                                    canScan = true;
                                }, 2000); // Delay 2 detik sebelum bisa scan lagi
                            }

                            // Inisialisasi scanner baru
                            function initScanner() {
                                // Cegah inisialisasi berulang
                                if (isInitializing || scannerInitialized) {
                                    return;
                                }

                                isInitializing = true;

                                // Bersihkan scanner lama jika ada
                                if (scanner) {
                                    try {
                                        scanner.clear();
                                        scanner = null;
                                        scannerInitialized = false;
                                    } catch (e) {
                                        console.log('Error clearing existing scanner:', e);
                                    }
                                }

                                // Pastikan element reader ada dan kosong
                                const readerElement = document.getElementById('reader');
                                if (!readerElement) {
                                    isInitializing = false;
                                    return;
                                }

                                // Bersihkan konten reader sebelum inisialisasi
                                readerElement.innerHTML = '';

                                try {
                                    // Buat instance scanner baru dengan konfigurasi
                                    scanner = new Html5QrcodeScanner("reader", {
                                        fps: 10, // Frame per second untuk scanning
                                        qrbox: {
                                            width: 200,
                                            height: 200
                                        } // Ukuran area scan
                                    });

                                    scanner.render(onScanSuccess); // Render scanner dengan callback
                                    scannerInitialized = true;
                                } catch (e) {
                                    console.log('Error initializing scanner:', e);
                                } finally {
                                    isInitializing = false;
                                }
                            }

                            // Setup scanner dengan pengecekan DOM ready
                            function setupScanner() {
                                // Cegah setup berulang jika scanner sudah aktif
                                if (scannerInitialized && scanner) {
                                    return;
                                }

                                if (document.getElementById('reader')) { // Pastikan element reader ada
                                    setTimeout(initScanner, 100); // Delay singkat untuk DOM stability
                                }
                            }

                            // Cleanup function untuk membersihkan scanner
                            function cleanupScanner() {
                                if (scanner) {
                                    try {
                                        scanner.clear();
                                        scanner = null;
                                        scannerInitialized = false;
                                        isInitializing = false;
                                    } catch (e) {
                                        console.log('Error during cleanup:', e);
                                    }
                                }

                                // Bersihkan element reader
                                const readerElement = document.getElementById('reader');
                                if (readerElement) {
                                    readerElement.innerHTML = '';
                                }
                            }

                            // Event listener untuk load pertama kali
                            document.addEventListener("DOMContentLoaded", function() {
                                // Bersihkan dulu sebelum setup
                                cleanupScanner();
                                setupScanner();
                            });

                            // Event listener untuk navigasi Livewire (wire:navigate)
                            document.addEventListener("livewire:navigated", function() {
                                // Bersihkan scanner lama sebelum setup yang baru
                                cleanupScanner();
                                setTimeout(setupScanner, 200); // Delay lebih lama untuk navigasi
                            });

                            // Cleanup saat halaman akan ditinggalkan
                            document.addEventListener("livewire:navigating", function() {
                                cleanupScanner();
                            });

                            // Listen event reset dari Livewire component
                            Livewire.on('resetScanner', () => {
                                cleanupScanner(); // Bersihkan scanner dulu

                                setTimeout(() => {
                                    canScan = true; // Enable scanning kembali
                                    initScanner(); // Inisialisasi ulang scanner
                                }, 1500); // Delay untuk memberi waktu proses sebelumnya selesai
                            });

                            // Listen event untuk keep scanner alive setelah scan berhasil
                            Livewire.on('keepScannerAlive', () => {
                                // Pastikan scanner tetap aktif dan ready untuk scan berikutnya
                                if (!scannerInitialized || !scanner) {
                                    setTimeout(() => {
                                        canScan = true;
                                        initScanner();
                                    }, 500);
                                } else {
                                    canScan = true; // Re-enable scanning
                                }
                            });

                            // Cleanup saat window akan di-unload (fallback)
                            window.addEventListener('beforeunload', cleanupScanner);
                        </script>

                    </div>
                </div>

                <div class="bg-white rounded shadow p-4 mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari produk..." class="form-control me-2">
                        @if ($search)
                            <button wire:click="clearSearch" class="btn btn-secondary">
                                Hapus
                            </button>
                        @endif
                    </div>

                    <div class="row">
                        @foreach ($barang as $produk)
                            <div class="col-6 col-md-4 mb-3">
                                <div class="card h-100">
                                    <div class="card-img-top d-flex align-items-center justify-content-center bg-light" style="height: 150px;">
                                        @if ($produk->foto)
                                            <img src="{{ Storage::url($produk->foto) }}" alt="{{ $produk->nama }}" class="img-fluid rounded">
                                        @else
                                            <svg class="text-muted" width="50" height="50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z">
                                                </path>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="card-body text-center">
                                        <h6 class="card-title text-truncate">{{ $produk->nama }}</h6>
                                        <p class="text-primary fw-bold mb-2">Rp {{ number_format($produk->harga_jual, 0, ',', '.') }}</p>
                                        <button wire:click="tambahProduk({{ $produk->id }})" class="btn btn-primary btn-sm w-100">
                                            <svg class="me-1" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                            Tambah
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if ($barang->isEmpty())
                        <div class="text-center py-4 text-muted">
                            <svg class="mb-3" width="50" height="50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            </svg>
                            <p>Produk tidak ditemukan</p>
                        </div>
                    @endif
                </div>

            </div>

            {{-- Kolom kanan --}}
            <div class="col-md-6">
                <div class="card shadow">
                    <div class="card-body">
                        @if (session()->has('error'))
                            <div class="alert alert-danger mt-2">{{ session('error') }}</div>
                        @endif
                        @if (session()->has('success'))
                            <div class="alert alert-success mt-2">{{ session('success') }}</div>
                        @endif

                        <h4 class="mb-3">Keranjang</h4>

                        <div class="table-container">
                            <table class="table table-bordered">
                                <thead class="thead-light">
                                    <tr>
                                        <th>Nama</th>
                                        <th>Qty</th>
                                        <th>Harga</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($keranjang as $item)
                                        <tr>
                                            <td>{{ $item['nama'] }}</td>
                                            {{-- <td>{{ $item['qty'] }}</td> --}}
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <span class="px-2">{{ $item['qty'] }}</span>
                                                    <button wire:click="tambahQty({{ $item['id'] }})" class="btn btn-sm btn-light me-1">+</button>
                                                    <button wire:click="kurangiQty({{ $item['id'] }})" class="btn btn-sm btn-light">-</button>
                                                </div>
                                            </td>
                                            <td>Rp{{ number_format($item['harga']) }}</td>
                                            <td>Rp{{ number_format($item['subtotal']) }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="4" class="text-center text-muted">
                                                <em>Keranjang kosong</em>
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <div class="row mb-3">
                            <div class="col-md-6">
                                <label for="nama_pelanggan" class="form-label">Nama Pelanggan:</label>
                                <input wire:model="nama_pelanggan" type="text" class="form-control" id="nama_pelanggan" placeholder="Masukkan nama pelanggan">
                            </div>
                            <div class="col-md-6">
                                <label for="nomor_meja" class="form-label">Nomor Meja:</label>
                                <input wire:model="nomor_meja" type="text" class="form-control" id="nomor_meja" placeholder="Masukkan nomor meja">
                            </div>
                        </div>

                        <h5 class="mt-3">Total: Rp{{ number_format($total) }}</h5>
                        <h6>Diskon: Rp{{ number_format($diskon) }}</h6>

                        <div class="mb-3">
                            <label for="tunai" class="form-label">Tunai:</label>
                            <input wire:model.live="tunai" type="number" class="form-control" id="tunai" required>
                        </div>

                        <h6>Kembalian: Rp{{ number_format($kembalian) }}</h6>

                        <div class="d-flex justify-content-between">
                            <button wire:click="simpanTransaksi" class="btn btn-primary mt-3 flex-grow-1 me-2" @disabled(!$tunai || empty($keranjang))>
                                Simpan Transaksi
                            </button>
                            <button wire:click="resetKeranjang" class="btn btn-danger mt-3 flex-grow-1 ms-2">
                                Reset Keranjang
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>
