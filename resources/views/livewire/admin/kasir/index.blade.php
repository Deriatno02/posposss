<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Data Kasir</h3>
                <p class="text-subtitle text-muted">Kelola Data Kasir</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Kasir</li>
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
                        <h4 class="card-title mb-0">Tabel Kasir</h4>
                        <a href="{{ Route('kasir.form') }}" class="btn btn-primary" wire:navigate> {{-- Tombol untuk menambah data kasir no reload menggunakan wire:navigate --}}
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
                                            <th>Email</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($kasir as $item)
                                            {{-- Looping data kasir --}}
                                            <tr>
                                                <td>{{ $loop->iteration }}</td> {{-- angka otomatis bertambah --}}
                                                <td>{{ $item->name }}</td>
                                                <td>{{ $item->email }}</td>
                                                <td>
                                                    <a href="{{ Route('kasir.form', $item->id) }}" wire:navigate class="btn icon icon-left btn-warning text-white"><i class="bi bi-pencil-square"></i>
                                                        Ubah</a> {{--  Tombol untuk mengubah data kasir sesuai id yang dipanggil --}}
                                                    <button onclick="konfirmasiHapus({{ $item->id }})" class="btn icon icon-left btn-danger"><i class="bi bi-trash2"></i> Hapus</button>
                                                    {{--  Tombol untuk menghapus data kasir sesuai id yang dipanggil --}}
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
