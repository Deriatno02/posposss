<div class="page-heading">
    
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Data Kategori</h3>
                <p class="text-subtitle text-muted">Temukan kategori terbaik untuk produk Anda</p>
            </div>

            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Kategori</li>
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
                        <h4 class="card-title mb-0">Tabel Kategori</h4>
                        <a href="{{ Route('kategori.form') }}" class="btn btn-primary" wire:navigate>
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
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody>
                                        @foreach ($kategori as $item)
                                            {{-- Looping data kategori --}}
                                            <tr>
                                                <td>{{ $loop->iteration }}</td> {{-- angka otomatis bertambah --}}
                                                <td>{{ $item->nama }}</td>
                                                <td>
                                                    <a href="{{ Route('kategori.form', $item->id) }}" wire:navigate class="btn icon icon-left btn-warning text-white"><i class="bi bi-pencil-square"></i>
                                                        Ubah</a>
                                                    <button onclick="konfirmasiHapus({{ $item->id }})" class="btn icon icon-left btn-danger"><i class="bi bi-trash2"></i> Hapus</button>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>

                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </section>

</div>
