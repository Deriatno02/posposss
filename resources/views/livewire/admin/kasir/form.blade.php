<div class="page-heading">
    <div class="page-title">
        <div class="row">
            <div class="col-12 col-md-6 order-md-1 order-last">
                <h3>Form Kasir</h3>
                <p class="text-subtitle text-muted">Tambah atau Edit Kasir</p>
            </div>
            <div class="col-12 col-md-6 order-md-2 order-first">
                <nav aria-label="breadcrumb" class="breadcrumb-header float-start float-lg-end">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="#">Dashboard</a></li>
                        <li class="breadcrumb-item active" aria-current="page">Kasir</li>
                        <li class="breadcrumb-item active" aria-current="page">Form</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
    <section class="section">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h4 class="card-title mb-0">Form Kasir</h4>
                <a href="{{ Route('kasir.index') }}" class="btn btn-primary" wire:navigate>
                    <i class="bi bi-box-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card-body">
                <div class="row">
                    <div class="col-md-12">
                        <form wire:submit.prevent='simpan'> {{-- Mencegah submit default dan memanggil fungsi 'simpan' --}}

                            <div class="form-group mb-2">
                                <label for="name">Nama Kasir</label>
                                {{-- Meenggunakan wire:model agar bis terhubung dengan property di class livewirenya --}}
                                <input type="text" class="form-control {{ $this->isValid('name') }}" id="name" wire:model.live='name' placeholder="Masukkan Nama Kasir">
                                @error('name')
                                    {{-- Menampilkan error jika validasi gagal --}}
                                    <p><small class="text-muted">{{ $message }}</small></p>
                                @enderror
                            </div>
                            <div class="form-group mb-2">
                                <label for="name">Email</label>
                                <input type="email" class="form-control {{ $this->isValid('email') }}" id="email" wire:model.live='email' placeholder="Masukkan Email Kasir">
                                @error('email')
                                    <p><small class="text-muted">{{ $message }}</small></p>
                                @enderror
                            </div>
                            <div class="form-group mb-2">
                                <label for="name">Password</label>
                                <input type="password" class="form-control {{ $this->isValid('password') }}" id="password" wire:model.live='password' placeholder="Masukkan Password">
                                @error('password')
                                    <p><small class="text-muted">{{ $message }}</small></p>
                                @enderror
                            </div>

                            {{-- Tombol untuk menyimpan data --}}
                            <button class="btn btn-success">Simpan</button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
</div>
