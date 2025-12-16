<div class="page-heading">

    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Data Produk</h3>
                <p class="text-subtitle text-muted">Kelola semua produk yang tersedia di toko dengan mudah dan cepat.</p>
            </div>

            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Produk</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    {{-- Tabel --}}
    <section class="section">
        <div class="row" id="basic-table">
            <div class="col-md-12">
                <div class="card">

                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h4 class="card-title mb-0">Tabel Produk</h4>
                        <a href="{{ Route('produk.form') }}" class="btn btn-primary" wire:navigate>
                            <i class="bi bi-plus-lg me-1"></i> Tambah
                        </a>
                    </div>

                    <div class="card-content">
                        <div class="card-body">
                            <div class="table-responsive">

                                <table class="table table-lg">
                                    <thead>
                                        <tr>
                                            <th>No</th>
                                            <th>Nama</th>
                                            <th>Kategori</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($produk as $item)
                                            {{-- Looping data produk --}}
                                            <tr>
                                                <td>{{ $loop->iteration }}</td> {{-- angka otomatis bertambah --}}
                                                <td>{{ $item->nama }}</td>
                                                <td>{{ $item->kategori->nama ?? '-' }}</td>
                                                <td>
                                                    <button type="button" class="btn icon icon-left btn-info text-white" data-bs-toggle="modal" data-bs-target="#detail{{ $item->id }}">
                                                        <i class="bi bi-eye"></i> Detail
                                                    </button> {{-- Tombol Modal Detail --}}

                                                    <a href="{{ Route('produk.form', $item->id) }}" wire:navigate class="btn icon icon-left btn-warning text-white"><i class="bi bi-pencil-square"></i>
                                                        Edit</a>
                                                    <button onclick="konfirmasiHapus({{ $item->id }})" class="btn icon icon-left btn-danger"><i class="bi bi-trash2"></i> Hapus</button>
                                                </td>
                                            </tr>
                                        @endforeach

                                    </tbody>
                                </table>

                                @foreach ($produk as $item)
                                    <div class="modal fade text-left" id="detail{{ $item->id }}" tabindex="-1" role="dialog" aria-labelledby="myModalLabel1" aria-hidden="true">
                                        <div class="modal-dialog modal-dialog-scrollable" role="document">
                                            <div class="modal-content">
                                                <div class="modal-header">
                                                    <h5 class="modal-title" id="myModalLabel1">Detail Produk {{ $item->nama }}</h5>
                                                    <button type="button" class="close rounded-pill" data-bs-dismiss="modal" aria-label="Close">
                                                        <i data-feather="x"></i>
                                                    </button>
                                                </div>

                                                <div class="modal-body">
                                                    <p>
                                                        <strong>Stok:</strong> {{ $item->stok }}<br>
                                                        <strong>Harga Beli:</strong> Rp {{ number_format($item->harga_beli, 0, ',', '.') }}<br>
                                                        <strong>Harga Jual:</strong> Rp {{ number_format($item->harga_jual, 0, ',', '.') }}<br>

                                                        <strong>Foto:</strong><br>
                                                        @if ($item->foto)
                                                            <img src="{{ Storage::url($item->foto) }}" alt="Foto Produk" class="img-fluid w-50"> <br>
                                                        @else
                                                            Tidak Ada Foto.
                                                        @endif

                                                        @if ($item->barcode)
                                                            <strong>Barcode:</strong><br>
                                                            <img id="barcode-{{ $item->id }}" src="https://bwipjs-api.metafloor.com/?bcid=code128&text={{ $item->barcode }}" alt="Barcode"
                                                                class="img-fluid w-50">
                                                            <p>{{ $item->barcode }}</p>
                                                            {{-- Tambahkan Ini --}}
                                                            <button type="button" class="btn btn-primary mt-2" onclick="downloadBarcode({{ $item->id }}, '{{ $item->nama }}')" wire:ignore>
                                                                Unduh Barcode
                                                            </button>
                                                            
                                                            <script>
                                                                function downloadBarcode(id, namaProduk) {
                                                                    const img = document.getElementById('barcode-' + id);
                                                                    if (!img) return alert("Barcode tidak ditemukan!");

                                                                    // Buat elemen canvas
                                                                    const canvas = document.createElement("canvas");
                                                                    const context = canvas.getContext("2d");

                                                                    // Tunggu gambar selesai di-load
                                                                    const barcodeImage = new Image();
                                                                    barcodeImage.crossOrigin = "anonymous";
                                                                    barcodeImage.src = img.src;

                                                                    barcodeImage.onload = function() {
                                                                        canvas.width = barcodeImage.width;
                                                                        canvas.height = barcodeImage.height;
                                                                        context.drawImage(barcodeImage, 0, 0);

                                                                        // Buat link download dengan nama produk
                                                                        const link = document.createElement("a");
                                                                        const sanitizedNamaProduk = namaProduk.replace(/[^a-zA-Z0-9]/g, '_'); // Sanitasi nama produk
                                                                        link.download = `barcode-${sanitizedNamaProduk}.png`;
                                                                        link.href = canvas.toDataURL("image/png");
                                                                        link.click();
                                                                    };
                                                                }
                                                            </script>
                                                        @else
                                                            <strong>Barcode:</strong>
                                                            <p>Tidak ada barcode yang tersedia.</p>
                                                        @endif
                                                    </p>
                                                </div>

                                                <div class="modal-footer">
                                                    <button type="button" class="btn" data-bs-dismiss="modal">
                                                        <i class="bx bx-x d-block d-sm-none"></i>
                                                        <span class="d-none d-sm-block">Tutup</span>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>

</div>
