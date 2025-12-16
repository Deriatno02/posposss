<div class="page-heading">

    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Form Produk</h3>
                <p class="text-subtitle text-muted">Tambah atau Edit Produk</p>
            </div>

            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Produk</li>
                        <li class="breadcrumb-item active" aria-current="page">Form</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <section class="section">
        <div class="card">

            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Form Produk</h4>
                <a href="{{ Route('produk.index') }}" class="btn btn-primary" wire:navigate>
                    <i class="bi bi-box-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">

                        <form wire:submit.prevent='simpan' enctype="multipart/form-data">
                            <div class="form-group mb-2">
                                <label for="nama">Nama Produk</label>
                                <input type="text" class="form-control {{ $this->isValid('nama') }}" id="nama" wire:model.live='nama' placeholder="Masukkan Nama">
                                @error('nama')
                                    <p><small class="text-muted">{{ $message }}</small></p>
                                @enderror
                            </div>

                            <div class="form-group mb-2">
                                <label for="kategori">Kategori</label>
                                <select class="form-select {{ $this->isValid('id_kategori') }}" id="kategori" wire:model.live='id_kategori'>
                                    <option selected disabled value="">Pilih Kategori</option>
                                    @foreach ($kategori as $item)
                                        <option value="{{ $item->id }}">{{ $item->nama }}</option>
                                    @endforeach
                                </select>
                            
                                @error('id_kategori')
                                    <p><small class="text-muted">{{ $message }}</small></p>
                                @enderror
                            </div>

                            <div class="form-group mb-2">
                                <label for="stok">Stok</label>
                                <input type="number" class="form-control {{ $this->isValid('stok') }}" id="stok" wire:model.live='stok' placeholder="Masukkan Stok">
                                @error('stok')
                                    <p><small class="text-muted">{{ $message }}</small></p>
                                @enderror
                            </div>

                            <div class="form-group mb-2">
                                <label for="harga_beli">Harga Beli</label>
                                <input type="number" class="form-control {{ $this->isValid('harga_beli') }}" id="harga_beli" wire:model.live='harga_beli' placeholder="Masukkan Harga Beli">
                                @error('harga_beli')
                                    <p><small class="text-muted">{{ $message }}</small></p>
                                @enderror
                            </div>

                            <div class="form-group mb-2">
                                <label for="harga_jual">Harga Jual</label>
                                <input type="number" class="form-control {{ $this->isValid('harga_jual') }}" id="harga_jual" wire:model.live='harga_jual' placeholder="Masukkan Harga Jual">
                                @error('harga_jual')
                                    <p><small class="text-muted">{{ $message }}</small></p>
                                @enderror
                            </div>

                            <div class="form-group mb-2">
                                <label for="foto">Foto Produk</label>
                                <input type="file" class="form-control {{ $this->isValid('foto') }}" id="foto" wire:model.live='foto'>
                                @error('foto')
                                    <p><small class="text-muted">{{ $message }}</small></p>
                                @enderror
                            </div>

                            <div class="row">

                                @if (empty(!$produk))
                                    <div class="col-md-6">
                                        <div class="form-group mb-2">
                                        <label class="col-sm-2 col-form-label d-flex">Foto Lama</label>
                                        <img src="{{ Storage::url($produk->foto) }}" class="img-thumbnail rounded w-50">
                                        </div>
                                    </div>
                                    
                                    @if (is_object($foto))
                                        <div class="col-md-6">
                                            <div class="form-group mb-2">
                                                <label class="col-sm-2 col-form-label d-flex">Foto Produk</label>
                                                <img src="{{ $foto->temporaryUrl() }}" class="img-thumbnail rounded w-50">
                                            </div>
                                        </div>
                                    @endif
                                    
                                @else
                                    <div class="col-md-6">
                                        @if (is_object($foto))
                                            <div class="form-group mb-2">
                                                <label class="col-sm-2 col-form-label d-flex">Foto Produk</label>
                                                <img src="{{ $foto->temporaryUrl() }}" class="img-thumbnail rounded w-50">
                                            </div>
                                        @endif
                                        
                                    </div>
                                @endif
                                
                            </div>

                            <button class="btn btn-success">Simpan</button>
                        </form>

                    </div>
                </div>
            </div>

        </div>
    </section>

</div>
