<div class="public-catalog-modern">
    <!-- Header Modern -->
    <header class="navbar navbar-expand-lg navbar-light fixed-top" 
            style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(139, 92, 246, 0.1); box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05); z-index: 1000;">
        <div class="container">
            <a class="navbar-brand fw-bold fs-2 d-flex align-items-center" href="{{ route('home') }}" 
               style="background: linear-gradient(135deg, #8B5CF6, #3B82F6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; letter-spacing: -0.5px;">
                <span class="me-2">✨</span> Warmindo Sam.Emir
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    style="filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link fw-medium px-3" href="{{ route('public.products') }}"
                                           style="color: #4B5563; transition: all 0.3s ease; position: relative;">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium px-3" href="{{ route('public.about') }}"
                                           style="color: #4B5563; transition: all 0.3s ease; position: relative;">Tentang</a></li>
                    @guest
                    <li class="nav-item"><a class="nav-link fw-medium px-3" href="{{ route('customer.register') }}"
                                           style="color: #4B5563; transition: all 0.3s ease; position: relative;">Daftar</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium px-3" href="{{ route('login') }}"
                                           style="color: #4B5563; transition: all 0.3s ease; position: relative;">Login</a></li>
                    @endguest
                   
                </ul>
            </div>
        </div>
    </header>

    <!-- Bagian Banner Hero Premium -->
    <section class="hero-banner py-5 position-relative overflow-hidden" 
             style="background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #8B5CF6 75%, #3B82F6 100%); 
                    background-size: 400% 400%; animation: gradientShift 15s ease infinite; min-height: 100vh; display: flex; align-items: center;">
        
        <!-- Elemen Latar Belakang Animasi -->
        <div class="position-absolute w-100 h-100" style="overflow: hidden;">
            <div class="floating-element position-absolute" 
                 style="width: 300px; height: 300px; background: rgba(255, 255, 255, 0.1); border-radius: 50%; 
                        top: 10%; left: 10%; animation: float 6s ease-in-out infinite;"></div>
            <div class="floating-element position-absolute" 
                 style="width: 200px; height: 200px; background: rgba(255, 255, 255, 0.08); border-radius: 50%; 
                        top: 60%; right: 15%; animation: float 8s ease-in-out infinite reverse;"></div>
            <div class="floating-element position-absolute" 
                 style="width: 150px; height: 150px; background: rgba(255, 255, 255, 0.06); border-radius: 50%; 
                        bottom: 20%; left: 20%; animation: float 7s ease-in-out infinite;"></div>
        </div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row align-items-center min-vh-100">
                <div class="col-lg-6">
                    <div class="hero-content">
                        <div class="badge bg-white bg-opacity-20 text-white px-3 py-2 rounded-pill mb-4 animate-fade-in">
                            <i class="fas fa-star me-2"></i>Premium Quality Since 2024
                        </div>
                        <h1 class="display-2 fw-bold mb-4 animate-fade-in text-white" 
                            style="letter-spacing: -2px; line-height: 1.1;">
                            Selamat Datang di<br>
                            <span style="background: linear-gradient(90deg, #fff, #f0f0f0); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                                Warmindo Sam.Emir
                            </span>
                        </h1>
                        <p class="lead mb-5 animate-slide-up text-white-90" 
                           style="font-size: 1.3rem; line-height: 1.6; opacity: 0.95;">
                            Temukan menu berkualitas dengan layanan terbaik. <br>
                            Pengalaman kuliner yang tak terlupakan dimulai di sini.
                        </p>
                        <div class="d-flex flex-wrap gap-3 animate-slide-up">
                            <a href="{{ route('login') }}" 
                               class="btn btn-light btn-lg px-5 py-3 rounded-pill animate-pulse" 
                               style="font-weight: 600; letter-spacing: 0.5px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
                                      transition: all 0.3s ease; border: none;">
                                <i class="fas fa-crown me-2 text-warning"></i>Mulai Belanja Premium
                            </a>
                            <a href="#" 
                               class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill" 
                               style="font-weight: 600; letter-spacing: 0.5px; backdrop-filter: blur(10px); 
                                      border: 2px solid rgba(255,255,255,0.3); transition: all 0.3s ease;">
                                <i class="fas fa-compass me-2"></i>Jelajahi Kategori
                            </a>
                        </div>
                        
                        <!-- Indikator Kepercayaan -->
                        <div class="row mt-5 animate-slide-up">
                            <div class="col-4 text-center">
                                <div class="text-white fw-bold fs-3">1000+</div>
                                <div class="text-white-80">Pelanggan Puas</div>
                            </div>
                            <div class="col-4 text-center">
                                <div class="text-white fw-bold fs-3">50+</div>
                                <div class="text-white-80">Menu Premium</div>
                            </div>
                            <div class="col-4 text-center">
                                <div class="text-white fw-bold fs-3">4.9⭐</div>
                                <div class="text-white-80">Rating</div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-6 text-center">
                    <div class="hero-image-wrapper position-relative animate-slide-up" 
                         style="perspective: 1000px;">
                        <div class="hero-image-3d" 
                             style="width: 450px; height: 450px; margin: 0 auto; position: relative; 
                                    transform-style: preserve-3d; animation: rotate3d 20s linear infinite;">
                            <div class="hero-image-glow position-absolute w-100 h-100 rounded-4" 
                                 style="background: radial-gradient(circle, rgba(255,255,255,0.3) 0%, transparent 70%); 
                                        filter: blur(40px); z-index: 1;"></div>
                            <img src="{{ asset('mazer/assets/static/images/faces/10.png') }}" 
                                alt="Hero Image" 
                                class="img-fluid position-relative rounded-4 shadow-2xl" 
                                style="width: 100%; height: 100%; object-fit: cover; z-index: 2; 
                                       box-shadow: 0 25px 50px rgba(0,0,0,0.3); border: 3px solid rgba(255,255,255,0.2);">
                        </div>
                        
                        <!-- Kartu Mengambang -->
                        <div class="position-absolute" style="top: 20px; right: 50px; animation: float 4s ease-in-out infinite;">
                            <div class="bg-white rounded-3 p-3 shadow-lg" style="transform: rotate(5deg);">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-award text-warning fs-4 me-2"></i>
                                    <div>
                                        <div class="fw-bold">Best Quality</div>
                                        <div class="small text-muted">2025 Award</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="position-absolute" style="bottom: 30px; left: 30px; animation: float 5s ease-in-out infinite reverse;">
                            <div class="bg-white rounded-3 p-3 shadow-lg" style="transform: rotate(-5deg);">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-heart text-danger fs-4 me-2"></i>
                                    <div>
                                        <div class="fw-bold"></div>
                                        <div class="small text-muted">98% Satisfaction</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Premium Features Section -->
    <section class="features py-5 position-relative" 
             style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.05), rgba(59, 130, 246, 0.05));">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-3">
                    <div class="feature-card p-4 rounded-4 h-100 animate-slide-up position-relative overflow-hidden" 
                         style="background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition: all 0.4s ease; 
                                border: 1px solid rgba(139, 92, 246, 0.1);">
                        <div class="feature-icon mb-3">
                            <div class="icon-wrapper" 
                                 style="width: 80px; height: 80px; margin: 0 auto; background: linear-gradient(135deg, #8B5CF6, #3B82F6); 
                                        border-radius: 20px; display: flex; align-items: center; justify-content: center; 
                                        box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3); transition: all 0.3s ease;">
                                <i class="fas fa-shipping-fast fa-2x text-white"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-2">Pengiriman Gratis</h5>
                        <p class="text-muted mb-0">Untuk pesanan di atas Rp 100.000</p>
                        <div class="position-absolute top-0 end-0 w-25 h-25" 
                             style="background: linear-gradient(135deg, #8B5CF6, #3B82F6); opacity: 0.1; 
                                    border-radius: 0 0 0 100%;"></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card p-4 rounded-4 h-100 animate-slide-up position-relative overflow-hidden" 
                         style="background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition: all 0.4s ease; 
                                border: 1px solid rgba(139, 92, 246, 0.1); animation-delay: 0.1s;">
                        <div class="feature-icon mb-3">
                            <div class="icon-wrapper" 
                                 style="width: 80px; height: 80px; margin: 0 auto; background: linear-gradient(135deg, #10B981, #059669); 
                                        border-radius: 20px; display: flex; align-items: center; justify-content: center; 
                                        box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3); transition: all 0.3s ease;">
                                <i class="fas fa-undo fa-2x text-white"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-2">Retur Hari Ini Juga</h5>
                        <p class="text-muted mb-0">Kembalikan jika tidak sesuai</p>
                        <div class="position-absolute top-0 end-0 w-25 h-25" 
                             style="background: linear-gradient(135deg, #10B981, #059669); opacity: 0.1; 
                                    border-radius: 0 0 0 100%;"></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card p-4 rounded-4 h-100 animate-slide-up position-relative overflow-hidden" 
                         style="background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition: all 0.4s ease; 
                                border: 1px solid rgba(139, 92, 246, 0.1); animation-delay: 0.2s;">
                        <div class="feature-icon mb-3">
                            <div class="icon-wrapper" 
                                 style="width: 80px; height: 80px; margin: 0 auto; background: linear-gradient(135deg, #F59E0B, #D97706); 
                                        border-radius: 20px; display: flex; align-items: center; justify-content: center; 
                                        box-shadow: 0 10px 25px rgba(245, 158, 11, 0.3); transition: all 0.3s ease;">
                                <i class="fas fa-shield-alt fa-2x text-white"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-2">Pembayaran Aman</h5>
                        <p class="text-muted mb-0">Transaksi terlindungi</p>
                        <div class="position-absolute top-0 end-0 w-25 h-25" 
                             style="background: linear-gradient(135deg, #F59E0B, #D97706); opacity: 0.1; 
                                    border-radius: 0 0 0 100%;"></div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="feature-card p-4 rounded-4 h-100 animate-slide-up position-relative overflow-hidden" 
                         style="background: white; box-shadow: 0 10px 30px rgba(0,0,0,0.08); transition: all 0.4s ease; 
                                border: 1px solid rgba(139, 92, 246, 0.1); animation-delay: 0.3s;">
                        <div class="feature-icon mb-3">
                            <div class="icon-wrapper" 
                                 style="width: 80px; height: 80px; margin: 0 auto; background: linear-gradient(135deg, #EF4444, #DC2626); 
                                        border-radius: 20px; display: flex; align-items: center; justify-content: center; 
                                        box-shadow: 0 10px 25px rgba(239, 68, 68, 0.3); transition: all 0.3s ease;">
                                <i class="fas fa-headset fa-2x text-white"></i>
                            </div>
                        </div>
                        <h5 class="fw-bold mb-2">Support 24/7</h5>
                        <p class="text-muted mb-0">Bantuan kapan saja</p>
                        <div class="position-absolute top-0 end-0 w-25 h-25" 
                             style="background: linear-gradient(135deg, #EF4444, #DC2626); opacity: 0.1; 
                                    border-radius: 0 0 0 100%;"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Premium Brand Ambassador Section -->
    <section class="brand-ambassador py-5 position-relative overflow-hidden" 
        style="background: linear-gradient(135deg, #667eea 0%, #764ba2 25%, #f093fb 50%, #8B5CF6 75%, #3B82F6 100%); 
               background-size: 400% 400%; animation: gradientShift 15s ease infinite;">
        
        <!-- Animated Background -->
        <div class="position-absolute w-100 h-100" style="overflow: hidden;">
            <div class="shimmer-effect position-absolute w-100 h-100" 
                 style="background: linear-gradient(90deg, transparent, rgba(255,255,255,0.1), transparent); 
                        animation: shimmer 3s infinite;"></div>
        </div>

        <div class="container position-relative" style="z-index: 2;">
            <div class="row">
                <div class="col-12 text-center">
                    <div class="badge bg-white bg-opacity-20 text-white px-4 py-2 rounded-pill mb-4 animate-fade-in">
                        <i class="fas fa-star me-2"></i>Our Ambassadors
                    </div>
                    <h2 class="fw-bold text-white mb-5 animate-fade-in" 
                        style="font-size: 3rem; letter-spacing: -1px;">
                        Brand Ambassador
                    </h2>
                    <div class="image-slider position-relative mx-auto" 
                         style="max-width: 500px; height: 500px; overflow: hidden; border-radius: 30px; 
                                box-shadow: 0 30px 60px rgba(0,0,0,0.3); border: 3px solid rgba(255,255,255,0.2);">
                        
                        <!-- Premium Frame -->
                        <div class="position-absolute w-100 h-100 rounded-3" 
                             style="border: 2px solid rgba(255,255,255,0.3); pointer-events: none; z-index: 3;"></div>
                        
                        <!-- Gambar 1 -->
                        <img src="{{ asset('mazer/assets/static/images/faces/11.png') }}" 
                            alt="Brand Ambassador 1" 
                            class="img-fluid fade-image position-absolute w-100 h-100 object-fit-cover rounded-3" 
                            style="animation-delay: 0s;">
                        
                        <!-- Gambar 2 -->
                        <img src="{{ asset('mazer/assets/static/images/faces/12.png') }}" 
                            alt="Brand Ambassador 2" 
                            class="img-fluid fade-image position-absolute w-100 h-100 object-fit-cover rounded-3" 
                            style="animation-delay: 4s;">
                        
                        <!-- Gambar 3 -->
                        <img src="{{ asset('mazer/assets/static/images/faces/13.png') }}" 
                            alt="Brand Ambassador 3" 
                            class="img-fluid fade-image position-absolute w-100 h-100 object-fit-cover rounded-3" 
                            style="animation-delay: 8s;">
                    </div>
                    
                    <!-- Ambassador Info -->
                    <div class="mt-5 animate-slide-up">
                        <div class="d-flex justify-content-center gap-4">
                            <div class="text-white">
                                <i class="fas fa-users fa-2x mb-2"></i>
                                <div class="fw-bold">3+</div>
                                <div class="small opacity-80">Ambassadors</div>
                            </div>
                            <div class="text-white">
                                <i class="fas fa-heart fa-2x mb-2"></i>
                                <div class="fw-bold">10K+</div>
                                <div class="small opacity-80">Followers</div>
                            </div>
                            <div class="text-white">
                                <i class="fas fa-trophy fa-2x mb-2"></i>
                                <div class="fw-bold">Premium</div>
                                <div class="small opacity-80">Quality</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Smart Produk Terlaris Section -->
    <section class="smart-best-sellers py-5 position-relative overflow-hidden"
             style="background: linear-gradient(135deg, rgba(255, 215, 0, 0.1), rgba(255, 165, 0, 0.1));">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <div class="badge bg-warning text-dark px-4 py-2 rounded-pill mb-4 animate-fade-in"
                         style="box-shadow: 0 4px 15px rgba(255, 193, 7, 0.3);">
                        <i class="fas fa-crown me-2"></i>Smart Produk Terlaris
                    </div>
                    <h2 class="fw-bold mb-3 animate-fade-in"
                        style="font-size: 2.5rem; letter-spacing: -1px; color: #1F2937;">
                        🔥 Produk Paling Diminati
                    </h2>
                    <p class="lead text-muted animate-slide-up"
                       style="font-size: 1.2rem; color: #6B7280;">
                        Berdasarkan data penjualan aktual - pilihan terbaik pelanggan kami
                    </p>
                </div>
            </div>

            <div class="row">
                @forelse($bestSellingProducts as $index => $product)
                    <div class="col-lg-2-4 col-md-4 col-sm-6 mb-4">
                        <div class="best-seller-card h-100 rounded-4 overflow-hidden shadow-sm animate-slide-up position-relative"
                             style="background: white; transition: all 0.4s ease; border: 2px solid rgba(255, 193, 7, 0.3);
                                    animation-delay: {{ $index * 0.1 }}s;">

                            <!-- Best Seller Badge -->
                            <div class="position-absolute top-0 start-0 w-100 z-index-3 p-2">
                                <div class="d-flex justify-content-between align-items-start">
                                    <div class="badge bg-warning text-dark px-2 py-1 rounded-pill fw-bold"
                                         style="font-size: 0.7rem; box-shadow: 0 2px 8px rgba(255, 193, 7, 0.4);">
                                        <i class="fas fa-fire me-1"></i>#{{ $index + 1 }}
                                    </div>
                                    <div class="badge bg-danger px-2 py-1 rounded-pill"
                                         style="font-size: 0.7rem;">
                                        <i class="fas fa-star me-1"></i>Terlaris
                                    </div>
                                </div>
                            </div>

                            <!-- Product Image -->
                            <div class="position-relative overflow-hidden" style="height: 200px;">
                                @if($product->foto)
                                    <img src="{{ Storage::url($product->foto) }}" alt="{{ $product->nama }}"
                                         class="img-fluid w-100 h-100 object-fit-cover best-seller-img">
                                @else
                                    <div class="d-flex align-items-center justify-content-center bg-light h-100">
                                        <i class="fas fa-box fa-3x text-muted opacity-50"></i>
                                    </div>
                                @endif

                                <!-- Overlay -->
                                <div class="position-absolute bottom-0 start-0 w-100 bg-gradient-to-t from-black/70 to-transparent p-2 opacity-0 best-seller-overlay">
                                    <div class="text-white text-center">
                                        <small class="fw-bold">{{ Str::limit($product->nama, 20) }}</small>
                                    </div>
                                </div>
                            </div>

                            <!-- Product Info -->
                            <div class="p-3">
                                <div class="mb-2">
                                    <h6 class="fw-bold mb-1 text-center" style="color: #1F2937; font-size: 0.9rem; line-height: 1.3;">
                                        {{ Str::limit($product->nama, 30) }}
                                    </h6>
                                    <div class="text-center">
                                        <span class="text-warning fw-bold" style="font-size: 0.9rem;">
                                            Rp {{ number_format($product->harga_jual, 0, ',', '.') }}
                                        </span>
                                    </div>
                                </div>

                                <div class="text-center mb-2">
                                    <small class="text-muted">
                                        <i class="fas fa-box me-1"></i>Stok: {{ $product->stok }}
                                    </small>
                                </div>

                                <a href="{{ route('login', ['redirect' => 'customer.order']) }}"
                                   class="btn btn-warning w-100 btn-sm rounded-3 py-2"
                                   style="font-weight: 600; font-size: 0.8rem; transition: all 0.3s ease;
                                          box-shadow: 0 2px 8px rgba(255, 193, 7, 0.3);">
                                    <i class="fas fa-shopping-cart me-1"></i>Beli Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5">
                        <div class="empty-state animate-fade-in">
                            <i class="fas fa-chart-line fa-5x text-muted mb-4 opacity-50"></i>
                            <h4 class="text-muted mb-3">Belum ada data penjualan</h4>
                            <p class="text-muted mb-4">Produk terbaru akan ditampilkan di sini setelah ada transaksi</p>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>
    </section>

    <!-- Premium Best Sellers Section -->
    <section class="best-sellers py-5" style="background: linear-gradient(135deg, rgba(249, 250, 251, 0.8), rgba(243, 244, 246, 0.8));">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <div class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill mb-4 animate-fade-in">
                        <i class="fas fa-fire me-2"></i>Best Sellers
                    </div>
                    <h2 class="fw-bold mb-3 animate-fade-in" 
                        style="font-size: 2.5rem; letter-spacing: -1px; color: #1F2937;">
                        Produk Terlaris
                    </h2>
                    <p class="lead text-muted animate-slide-up" 
                       style="font-size: 1.2rem; color: #6B7280;">
                        Pilihan terbaik dari koleksi premium kami
                    </p>
                </div>
            </div>

            <!-- Premium Category Filter -->
            <div class="row mb-4">
                <div class="col-md-6 offset-md-3">
                    <div class="category-filter-wrapper bg-white rounded-4 p-3 shadow-sm">
                        <label for="category-select" class="form-label fw-bold text-muted mb-2">
                            <i class="fas fa-filter me-2"></i>Filter Kategori
                        </label>
                        <select id="category-select" wire:model.live="selectedCategory"
                                class="form-select rounded-3"
                                style="border: 2px solid #E5E7EB; padding: 12px 20px; font-size: 16px;
                                       background: white; transition: all 0.3s ease;">
                            <option value="">Semua Kategori</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}">{{ $category->nama }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <!-- Premium Search Bar -->
            <div class="row mb-5">
                <div class="col-md-6 offset-md-3">
                    <div class="search-wrapper position-relative">
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0" 
                                  style="border: 2px solid #E5E7EB; border-right: none; border-radius: 15px 0 0 15px;">
                                <i class="fas fa-search text-muted"></i>
                            </span>
                            <input type="text" wire:model.live.debounce.300ms="search" 
                                   class="form-control border-start-0 border-end-0" 
                                   placeholder="Cari produk premium..." 
                                   style="border: 2px solid #E5E7EB; border-left: none; border-right: none; 
                                          padding: 12px 20px; font-size: 16px;">
                            <button class="btn bg-white border-start-0" wire:click="clearSearch"
                                    style="border: 2px solid #E5E7EB; border-left: none; border-radius: 0 15px 15px 0;">
                                <i class="fas fa-times text-muted"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>

            <div class="tab-content">
                <div class="tab-pane fade show active" id="all">
                    <div class="row">
                        @forelse($products as $index => $product)
                            <div class="col-lg-3 col-md-6 mb-4">
                                <div class="product-card h-100 rounded-4 overflow-hidden shadow-sm animate-slide-up position-relative" 
                                     style="background: white; transition: all 0.4s ease; border: 1px solid rgba(139, 92, 246, 0.1); 
                                            animation-delay: {{ $index * 0.1 }}s;">
                                    
                                    <!-- Premium Badge -->
                                    <div class="position-absolute top-0 start-0 w-100 z-index-3 p-3">
                                        <div class="d-flex justify-content-between align-items-start">
                                            <div class="badge bg-success px-3 py-2 rounded-pill" 
                                                 style="background: linear-gradient(135deg, #10B981, #059669) !important; 
                                                        box-shadow: 0 4px 15px rgba(16, 185, 129, 0.3);">
                                                <i class="fas fa-fire me-1"></i>Terlaris
                                            </div>
                                            <button class="btn btn-sm btn-light rounded-circle p-2" 
                                                    style="width: 35px; height: 35px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
                                                <i class="fas fa-heart text-muted"></i>
                                            </button>
                                        </div>
                                    </div>
                                    
                                    <!-- Product Image -->
                                    <div class="position-relative overflow-hidden" style="height: 280px;">
                                        @if($product->foto)
                                            <img src="{{ Storage::url($product->foto) }}" alt="{{ $product->nama }}" 
                                                 class="img-fluid w-100 h-100 object-fit-cover product-img">
                                        @else
                                            <div class="d-flex align-items-center justify-content-center bg-light h-100">
                                                <i class="fas fa-box fa-5x text-muted opacity-50"></i>
                                            </div>
                                        @endif
                                        
                        <!-- Overlay Gambar -->
                                        <div class="position-absolute bottom-0 start-0 w-100 bg-gradient-to-t from-black/50 to-transparent p-3 opacity-0 hover-overlay">
                                            <div class="text-white">
                                                <i class="fas fa-search-plus me-2"></i>View Details
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Product Info -->
                                    <div class="p-4">
                                        <div class="mb-3">
                                            <div class="d-flex justify-content-between align-items-start mb-2">
                                                <h6 class="fw-bold mb-0" style="color: #1F2937; font-size: 1.1rem;">
                                                    {{ Str::limit($product->nama, 25) }}
                                                </h6>
                                                <div class="rating-stars">
                                                    <i class="fas fa-star text-warning"></i>
                                                    <i class="fas fa-star text-warning"></i>
                                                    <i class="fas fa-star text-warning"></i>
                                                    <i class="fas fa-star text-warning"></i>
                                                    <i class="fas fa-star-half-alt text-warning"></i>
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <div>
                                                <span class="text-primary h5 mb-0 fw-bold" 
                                                      style="background: linear-gradient(135deg, #8B5CF6, #3B82F6); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">
                                                    Rp {{ number_format($product->harga_jual, 0, ',', '.') }}
                                                </span>
                                            </div>
                                            <div class="text-end">
                                                <span class="badge bg-light text-muted px-2 py-1">
                                                    <i class="fas fa-box me-1"></i>Stok: {{ $product->stok }}
                                                </span>
                                            </div>
                                        </div>
                                        
                                        <p class="text-muted small mb-4" style="line-height: 1.5;">
                                            {{ Str::limit($product->deskripsi ?? 'Produk berkualitas premium dengan standar tertinggi', 50) }}
                                        </p>
                                        
                                        <a href="{{ route('login', ['redirect' => 'customer.order']) }}" 
                                           class="btn btn-primary w-100 product-btn rounded-3 py-3" 
                                           style="background: linear-gradient(135deg, #8B5CF6, #3B82F6); border: none; 
                                                  font-weight: 600; letter-spacing: 0.5px; transition: all 0.3s ease; 
                                                  box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);">
                                            <i class="fas fa-shopping-cart me-2"></i>Login Untuk Memesan
                                        </a>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="col-12 text-center py-5">
                                <div class="empty-state animate-fade-in">
                                    <i class="fas fa-fire fa-5x text-muted mb-4 opacity-50"></i>
                                    <h4 class="text-muted mb-3">No best-selling products available at the moment</h4>
                                    <p class="text-muted mb-4">Check back later for the latest updates!</p>
                                    <a href="{{ route('home') }}" 
                                       class="btn btn-primary px-5 py-3 rounded-pill" 
                                       style="background: linear-gradient(135deg, #8B5CF6, #3B82F6); border: none;">
                                        <i class="fas fa-arrow-left me-2"></i>View All Products
                                    </a>
                                </div>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            @if($products->hasPages())
                <nav class="mt-5">
                    <ul class="pagination justify-content-center">
                        {{ $products->links('pagination::bootstrap-5') }}
                    </ul>
                </nav>
            @endif
        </div>
    </section>

    <!-- ===== Untuk Css Modern ===== -->
    <style>
    /* === Core Animations === */
    @keyframes fadeIn { 
        from { opacity: 0; transform: translateY(20px); } 
        to { opacity: 1; transform: translateY(0); } 
    }
    
    @keyframes slideUp { 
        from { transform: translateY(40px); opacity: 0; } 
        to { transform: translateY(0); opacity: 1; } 
    }
    
    @keyframes pulse { 
        0%, 100% { transform: scale(1); } 
        50% { transform: scale(1.05); } 
    }
    
    @keyframes gradientShift { 
        0% { background-position: 0% 50%; } 
        50% { background-position: 100% 50%; } 
        100% { background-position: 0% 50%; } 
    }
    
    @keyframes float {
        0%, 100% { transform: translateY(0px) rotate(0deg); }
        50% { transform: translateY(-20px) rotate(5deg); }
    }
    
    @keyframes rotate3d {
        0% { transform: rotateY(0deg); }
        100% { transform: rotateY(360deg); }
    }
    
    @keyframes shimmer {
        0% { transform: translateX(-100%); }
        100% { transform: translateX(100%); }
    }
    
    @keyframes crossFade {
        0% { opacity: 1; }
        25% { opacity: 1; }
        33.33% { opacity: 0; }
        91.66% { opacity: 0; }
        100% { opacity: 1; }
    }

    /* === Base Animation Classes === */
    .animate-fade-in { animation: fadeIn 1.2s ease-out; }
    .animate-slide-up { animation: slideUp 0.8s ease-out forwards; }

    /* === Premium Product Cards === */
    .product-card {
        position: relative;
        overflow: hidden;
    }
    
    .product-card:hover {
        transform: translateY(-15px) scale(1.02);
        box-shadow: 0 25px 50px rgba(139, 92, 246, 0.15);
        border-color: rgba(139, 92, 246, 0.3);
    }
    
    .product-card:hover .product-img {
        transform: scale(1.1);
    }
    
    .product-card:hover .hover-overlay {
        opacity: 1;
    }
    
    .product-img {
        transition: transform 0.6s ease;
    }
    
    .hover-overlay {
        transition: opacity 0.3s ease;
    }
    
    .product-btn {
        position: relative;
        overflow: hidden;
    }
    
    .product-btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 25px rgba(139, 92, 246, 0.4);
    }
    
    .product-btn::before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.2), transparent);
        transition: left 0.5s;
    }
    
    .product-btn:hover::before {
        left: 100%;
    }

    /* === Premium Feature Cards === */
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.12);
        border-color: rgba(139, 92, 246, 0.2);
    }
    
    .feature-card:hover .icon-wrapper {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 15px 35px rgba(139, 92, 246, 0.4);
    }

    /* === Premium Brand Ambassador === */
    .brand-ambassador {
        color: white;
        position: relative;
    }

    .brand-ambassador .image-slider {
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease;
    }
    
    .brand-ambassador .image-slider:hover {
        transform: scale(1.02);
    }

    .brand-ambassador .fade-image {
        position: absolute;
        top: 0;
        left: 0;
        opacity: 0;
        transition: opacity 1.5s ease-in-out;
        animation: crossFade 12s infinite;
        object-fit: cover;
    }

    /* === Navigation Enhancements === */
    .nav-link {
        position: relative;
        transition: all 0.3s ease;
    }
    
    .nav-link::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 50%;
        width: 0;
        height: 2px;
        background: linear-gradient(135deg, #8B5CF6, #3B82F6);
        transition: all 0.3s ease;
        transform: translateX(-50%);
    }
    
    .nav-link:hover::after {
        width: 80%;
    }
    
    .nav-link:hover {
        color: #8B5CF6 !important;
        transform: translateY(-2px);
    }

    /* === Category Tabs === */
    .nav-pills .nav-link {
        transition: all 0.3s ease;
    }
    
    .nav-pills .nav-link:hover {
        background: rgba(139, 92, 246, 0.1);
        color: #8B5CF6;
        transform: translateY(-2px);
        box-shadow: 0 4px 15px rgba(139, 92, 246, 0.2);
    }

    /* === Search Bar === */
    .search-wrapper .form-control:focus {
        border-color: #8B5CF6;
        box-shadow: 0 0 0 0.2rem rgba(139, 92, 246, 0.25);
    }

    /* === Hero Section Enhancements === */
    .hero-image-3d:hover {
        animation-play-state: paused;
        transform: rotateY(180deg);
    }
    
    .floating-element {
        filter: blur(1px);
    }

    /* === Rating Stars === */
    .rating-stars {
        font-size: 12px;
    }

    /* === Smart Best Seller Cards === */
    .best-seller-card {
        position: relative;
        overflow: hidden;
        transition: all 0.4s ease;
    }

    .best-seller-card:hover {
        transform: translateY(-8px) scale(1.03);
        box-shadow: 0 15px 35px rgba(255, 193, 7, 0.25);
        border-color: rgba(255, 193, 7, 0.5);
    }

    .best-seller-card:hover .best-seller-img {
        transform: scale(1.08);
    }

    .best-seller-card:hover .best-seller-overlay {
        opacity: 1;
    }

    .best-seller-img {
        transition: transform 0.5s ease;
    }

    .best-seller-overlay {
        transition: opacity 0.3s ease;
    }

    .col-lg-2-4 {
        flex: 0 0 auto;
        width: 20%;
    }

    @media (max-width: 1200px) {
        .col-lg-2-4 {
            width: 25%;
        }
    }

    @media (max-width: 992px) {
        .col-lg-2-4 {
            width: 33.333%;
        }
    }

    @media (max-width: 768px) {
        .col-lg-2-4 {
            width: 50%;
        }
    }

    @media (max-width: 576px) {
        .col-lg-2-4 {
            width: 100%;
        }
    }

    /* === Responsive Design === */
    @media (max-width: 768px) {
        .hero-image-3d {
            width: 300px !important;
            height: 300px !important;
        }
        
        .display-2 {
            font-size: 2.5rem !important;
        }
        
        .brand-ambassador .image-slider {
            max-width: 350px !important;
            height: 350px !important;
        }
    }

    /* === Premium Scrollbar === */
    ::-webkit-scrollbar {
        width: 10px;
    }
    
    ::-webkit-scrollbar-track {
        background: #f1f1f1;
    }
    
    ::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #8B5CF6, #3B82F6);
        border-radius: 5px;
    }
    
    ::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #7C3AED, #2563EB);
    }
    </style>
</div>