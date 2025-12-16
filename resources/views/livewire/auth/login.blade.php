<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">

            @if (session()->has('error-message'))
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    {{ session('error-message') }}
                </div>
            @endif
            
            <div class="card shadow border-0">
                <div class="row g-0">
                    <!-- Gambar di sebelah kiri -->
                    <div class="col-md-6 d-none d-md-block">
                        <img src="{{ asset('mazer/assets/static/images/faces/LD.png') }}" alt="Login Illustration" class="img-fluid h-100 w-100 object-fit-cover rounded-start">
                    </div>
                    
                    <!-- Form di sebelah kanan -->
                    <div class="col-md-6 p-4">
                        <h2 class="fw-bold mb-2">Selamat Datang di Warmindo Sam.Emir</h2>
                        <p class="text-muted mb-4">Silhakan masukkan email dan password Anda</p>
                        <form wire:submit.prevent='login'>
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                    <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" placeholder="Masukkan Email Anda" wire:model.live='email'>
                                    @error('email')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Password</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="fas fa-lock"></i></span>
                                    <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" placeholder="Masukkan Password" wire:model.live='password'>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <button class="btn btn-primary w-100 mb-3">Masuk</button>
                        </form>

                    </div>
                </div> <!-- row -->
            </div> <!-- card -->
        </div>
    </div>
</div>