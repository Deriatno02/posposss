<div class="page-heading">

    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Form Kategori</h3>
                <p class="text-subtitle text-muted">Tambah atau Edit Kategori</p>
            </div>

            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Kategori</li>
                        <li class="breadcrumb-item active" aria-current="page">Form</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Form Kategori</h4>
                <a href="{{ Route('kategori.index') }}" class="btn btn-primary" wire:navigate>
                    <i class="bi bi-box-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">

                        <form wire:submit.prevent='simpan'>
                            <div class="form-group mb-2">
                                <label for="nama">Nama Kategori</label>
                                <input type="text" class="form-control {{ $this->isValid('nama') }}" id="nama" wire:model.live='nama' placeholder="Masukkan Nama">
                                @error('nama')
                                    <p><small class="text-muted">{{ $message }}</small></p>
                                @enderror
                            </div>

                            <button class="btn btn-success">Simpan</button>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </section>

</div>
