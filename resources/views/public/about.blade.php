@extends('layouts.public')

@section('content')
<div class="public-about-modern">
    <!-- Header Modern -->
    <header class="navbar navbar-expand-lg navbar-light fixed-top" 
            style="background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(20px); border-bottom: 1px solid rgba(139, 92, 246, 0.1); box-shadow: 0 4px 30px rgba(0, 0, 0, 0.05); z-index: 1000;">
        <div class="container">
            <a class="navbar-brand fw-bold fs-2 d-flex align-items-center" href="{{ route('home') }}" 
               style="background: linear-gradient(135deg, #8B5CF6, #3B82F6); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text; letter-spacing: -0.5px;">
                <span class="me-2">✨</span> WARMINDO SAM.EMIR
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                    style="filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item"><a class="nav-link fw-medium px-3" href="{{ route('home') }}"
                                           style="color: #4B5563; transition: all 0.3s ease; position: relative;">Beranda</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium px-3 active" href="{{ route('public.about') }}"
                                           style="color: #4B5563; transition: all 0.3s ease; position: relative;">Tentang</a></li>
                    <li class="nav-item"><a class="nav-link fw-medium px-3" href="{{ route('public.products') }}"
                                           style="color: #4B5563; transition: all 0.3s ease; position: relative;">Menu</a></li>
                    @guest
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
                    background-size: 400% 400%; animation: gradientShift 15s ease infinite; min-height: 100vh; display: flex; align-items: center; margin-top: 80px;">
        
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
                            Tentang<br>
                            <span style="background: linear-gradient(90deg, #fff, #f0f0f0); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;">
                                Warmindo Sam.Emir
                            </span>
                        </h1>
                        <p class="lead mb-5 animate-slide-up text-white-90" 
                           style="font-size: 1.3rem; line-height: 1.6; opacity: 0.95;">
                            Destinasi kuliner premium di depan Kampus 2 ITN Malang<br>
                            dengan cita rasa yang tak terlupakan.
                        </p>
                        <div class="d-flex flex-wrap gap-3 animate-slide-up">
                            <a href="{{ route('home') }}" 
                               class="btn btn-light btn-lg px-5 py-3 rounded-pill animate-pulse" 
                               style="font-weight: 600; letter-spacing: 0.5px; box-shadow: 0 10px 30px rgba(0,0,0,0.2); 
                                      transition: all 0.3s ease; border: none;">
                                <i class="fas fa-home me-2"></i>Kembali ke Beranda
                            </a>
                            <a href="{{ route('public.products') }}" 
                               class="btn btn-outline-light btn-lg px-5 py-3 rounded-pill" 
                               style="font-weight: 600; letter-spacing: 0.5px; backdrop-filter: blur(10px); 
                                      border: 2px solid rgba(255,255,255,0.3); transition: all 0.3s ease;">
                                <i class="fas fa-utensils me-2"></i>Lihat Menu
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
                                alt="About Warmindo" 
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
                                        <div class="small text-muted">2024 Award</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="position-absolute" style="bottom: 30px; left: 30px; animation: float 5s ease-in-out infinite reverse;">
                            <div class="bg-white rounded-3 p-3 shadow-lg" style="transform: rotate(-5deg);">
                                <div class="d-flex align-items-center">
                                    <i class="fas fa-heart text-danger fs-4 me-2"></i>
                                    <div>
                                        <div class="fw-bold">Customer Love</div>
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

    <!-- Premium Gallery Section -->
    <section class="premium-gallery py-5 position-relative overflow-hidden"
             style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.05), rgba(59, 130, 246, 0.05));">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <div class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill mb-4 animate-fade-in">
                        <i class="fas fa-images me-2"></i>Galeri Premium
                    </div>
                    <h2 class="fw-bold mb-3 animate-fade-in" 
                        style="font-size: 2.5rem; letter-spacing: -1px; color: #1F2937;">
                        Visualisasi Menu Terbaik
                    </h2>
                    <p class="lead text-muted animate-slide-up" 
                       style="font-size: 1.2rem; color: #6B7280;">
                        Nikmati visualisasi menu terbaik dan suasana yang kami tawarkan
                    </p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="gallery-container position-relative animate-slide-up">
                        <!-- Main Image Display -->
                        <div class="main-image position-relative rounded-4 overflow-hidden shadow-lg"
                             style="height: 300px; background: linear-gradient(135deg, #8B5CF6, #3B82F6);">
                            <img id="gallery-image" src="" alt="" class="w-100 h-100 object-fit-contain d-none">
                            <div class="position-absolute w-100 h-100 d-flex align-items-center justify-content-center text-white p-5" id="gallery-overlay">
                                <div class="w-32 h-32 bg-white bg-opacity-20 backdrop-blur-sm rounded-full d-flex align-items-center justify-content-center shadow-2xl">
                                    <i class="fas fa-utensils fa-3x"></i>
                                </div>
                            </div>

                            <!-- Navigation Buttons -->
                            <button onclick="previousImage()"
                                    class="position-absolute start-0 top-50 translate-middle-y btn btn-light rounded-circle shadow-lg m-3"
                                    style="width: 50px; height: 50px; z-index: 3;">
                                <i class="fas fa-chevron-left"></i>
                            </button>
                            <button onclick="nextImage()"
                                    class="position-absolute end-0 top-50 translate-middle-y btn btn-light rounded-circle shadow-lg m-3"
                                    style="width: 50px; height: 50px; z-index: 3;">
                                <i class="fas fa-chevron-right"></i>
                            </button>
                        </div>

                        <!-- Product Info -->
                        <div class="gallery-info text-center mt-3">
                            <h4 id="gallery-title" class="fw-bold mb-2" style="color: #1F2937; font-size: 1.5rem;">Loading...</h4>
                            <p id="gallery-description" class="text-muted mb-0" style="font-size: 1rem;">Memuat produk...</p>
                        </div>

                        <!-- Thumbnail Navigation -->
                        <div id="thumbnail-navigation" class="thumbnail-navigation d-flex justify-content-center mt-4 gap-3">
                            <!-- Dots will be generated dynamically -->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="main-content py-5" style="background: white;">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="row">
                        <!-- Sejarah Kami -->
                        <div class="col-md-6 mb-4">
                            <div class="content-card h-100 p-5 rounded-4 shadow-sm animate-slide-up position-relative overflow-hidden" 
                                 style="background: white; transition: all 0.4s ease; border: 1px solid rgba(139, 92, 246, 0.1);">
                                <div class="position-absolute top-0 start-0 w-100 h-100" 
                                     style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.05), transparent); z-index: 0;"></div>
                                <div class="position-relative" style="z-index: 1;">
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="icon-wrapper me-3" 
                                             style="width: 60px; height: 60px; background: linear-gradient(135deg, #8B5CF6, #3B82F6); 
                                                    border-radius: 15px; display: flex; align-items: center; justify-content: center; 
                                                    box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3); transition: all 0.3s ease;">
                                            <i class="fas fa-store fa-2x text-white"></i>
                                        </div>
                                        <h3 class="fw-bold mb-0" style="color: #1F2937; font-size: 1.5rem;">Sejarah Kami</h3>
                                    </div>
                                    <p class="text-muted mb-4" style="line-height: 1.6;">
                                        WARMINDO SAM.EMIR adalah destinasi kuliner premium yang berlokasi strategis di depan Kampus 2 ITN Malang. 
                                        Dengan gedung yang menyatu dengan Kos Putri Teduh Asri, kami menghadirkan konsep dining yang eksklusif 
                                        namun tetap accessible untuk seluruh kalangan.
                                    </p>
                                    <a href="#" class="btn btn-outline-primary rounded-pill">
                                        Learn More <i class="fas fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Misi Kami -->
                        <div class="col-md-6 mb-4">
                            <div class="content-card h-100 p-5 rounded-4 shadow-sm animate-slide-up position-relative overflow-hidden" 
                                 style="background: white; transition: all 0.4s ease; border: 1px solid rgba(59, 130, 246, 0.1); animation-delay: 0.1s;">
                                <div class="position-absolute top-0 start-0 w-100 h-100" 
                                     style="background: linear-gradient(135deg, rgba(59, 130, 246, 0.05), transparent); z-index: 0;"></div>
                                <div class="position-relative" style="z-index: 1;">
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="icon-wrapper me-3" 
                                             style="width: 60px; height: 60px; background: linear-gradient(135deg, #3B82F6, #2563EB); 
                                                    border-radius: 15px; display: flex; align-items: center; justify-content: center; 
                                                    box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3); transition: all 0.3s ease;">
                                            <i class="fas fa-heart fa-2x text-white"></i>
                                        </div>
                                        <h3 class="fw-bold mb-0" style="color: #1F2937; font-size: 1.5rem;">Misi Kami</h3>
                                    </div>
                                    <p class="text-muted mb-4" style="line-height: 1.6;">
                                        Memberikan pengalaman kuliner yang luar biasa dengan fokus pada kualitas premium, 
                                        kebersihan maksimal, dan pelayanan yang personalized. Kami percaya bahwa setiap suapan 
                                        adalah pengalaman yang memorable, terutama untuk komunitas akademika ITN Malang.
                                    </p>
                                    <a href="#" class="btn btn-outline-primary rounded-pill">
                                        Our Values <i class="fas fa-arrow-right ms-2"></i>
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <!-- Jam Operasional -->
                        <div class="col-md-6 mb-4">
                            <div class="content-card h-100 p-5 rounded-4 shadow-sm animate-slide-up position-relative overflow-hidden" 
                                 style="background: white; transition: all 0.4s ease; border: 1px solid rgba(16, 185, 129, 0.1); animation-delay: 0.2s;">
                                <div class="position-absolute top-0 start-0 w-100 h-100" 
                                     style="background: linear-gradient(135deg, rgba(16, 185, 129, 0.05), transparent); z-index: 0;"></div>
                                <div class="position-relative" style="z-index: 1;">
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="icon-wrapper me-3" 
                                             style="width: 60px; height: 60px; background: linear-gradient(135deg, #10B981, #059669); 
                                                    border-radius: 15px; display: flex; align-items: center; justify-content: center; 
                                                    box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3); transition: all 0.3s ease;">
                                            <i class="fas fa-clock fa-2x text-white"></i>
                                        </div>
                                        <h3 class="fw-bold mb-0" style="color: #1F2937; font-size: 1.5rem;">Jam Operasional</h3>
                                    </div>
                                    <div class="schedule-info">
                                        <div class="d-flex justify-content-between align-items-center p-3 mb-3 rounded-3" 
                                             style="background: rgba(16, 185, 129, 0.1);">
                                            <span class="fw-semibold">Senin - Jumat</span>
                                            <span class="badge bg-success px-3 py-2 rounded-pill">07:00 - 21:00</span>
                                        </div>
                                        <div class="d-flex justify-content-between align-items-center p-3 rounded-3" 
                                             style="background: rgba(59, 130, 246, 0.1);">
                                            <span class="fw-semibold">Sabtu - Minggu</span>
                                            <span class="badge bg-primary px-3 py-2 rounded-pill">08:00 - 00:00</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Lokasi -->
                        <div class="col-md-6 mb-4">
                            <div class="content-card h-100 p-5 rounded-4 shadow-sm animate-slide-up position-relative overflow-hidden" 
                                 style="background: white; transition: all 0.4s ease; border: 1px solid rgba(245, 158, 11, 0.1); animation-delay: 0.3s;">
                                <div class="position-absolute top-0 start-0 w-100 h-100" 
                                     style="background: linear-gradient(135deg, rgba(245, 158, 11, 0.05), transparent); z-index: 0;"></div>
                                <div class="position-relative" style="z-index: 1;">
                                    <div class="d-flex align-items-center mb-4">
                                        <div class="icon-wrapper me-3" 
                                             style="width: 60px; height: 60px; background: linear-gradient(135deg, #F59E0B, #D97706); 
                                                    border-radius: 15px; display: flex; align-items: center; justify-content: center; 
                                                    box-shadow: 0 10px 25px rgba(245, 158, 11, 0.3); transition: all 0.3s ease;">
                                            <i class="fas fa-map-marker-alt fa-2x text-white"></i>
                                        </div>
                                        <h3 class="fw-bold mb-0" style="color: #1F2937; font-size: 1.5rem;">Lokasi Premium</h3>
                                    </div>
                                    <div class="location-info">
                                        <div class="d-flex align-items-start mb-3">
                                            <i class="fas fa-map-marker-alt text-warning me-3 mt-1"></i>
                                            <div>
                                                <p class="fw-semibold mb-1">Jl. Golf No.78 Tasikmadu, Malang</p>
                                                <p class="text-muted mb-0">Kota Malang, Indonesia</p>
                                            </div>
                                        </div>
                                        <div class="d-flex align-items-center">
                                            <div class="icon-wrapper me-3" 
                                                 style="width: 40px; height: 40px; background: linear-gradient(135deg, #3B82F6, #2563EB); 
                                                        border-radius: 10px; display: flex; align-items: center; justify-content: center;">
                                                <i class="fas fa-phone text-white"></i>
                                            </div>
                                            <div>
                                                <p class="fw-semibold mb-1">Hotline Reservation</p>
                                                <p class="text-muted mb-0">(021) 123-4567 / (021) 123-6666</p>
                                            </div>
                                        </div>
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
    <section class="premium-features py-5 position-relative overflow-hidden"
             style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.05), rgba(59, 130, 246, 0.05));">
        <div class="container">
            <div class="row mb-5">
                <div class="col-12 text-center">
                    <div class="badge bg-primary bg-opacity-10 text-primary px-4 py-2 rounded-pill mb-4 animate-fade-in">
                        <i class="fas fa-star me-2"></i>Kenapa Memilih Kami?
                    </div>
                    <h2 class="fw-bold mb-3 animate-fade-in" 
                        style="font-size: 2.5rem; letter-spacing: -1px; color: #1F2937;">
                        Keunggulan Premium Kami
                    </h2>
                    <p class="lead text-muted animate-slide-up" 
                       style="font-size: 1.2rem; color: #6B7280;">
                        Komitmen kami pada excellence dalam setiap aspek pengalaman dining Anda
                    </p>
                </div>
            </div>

            <div class="row justify-content-center">
                <div class="col-lg-10">
                    <div class="row g-4">
                        <div class="col-md-4">
                            <div class="feature-card h-100 p-4 rounded-4 shadow-sm animate-slide-up position-relative overflow-hidden" 
                                 style="background: white; transition: all 0.4s ease; border: 1px solid rgba(139, 92, 246, 0.1);">
                                <div class="position-absolute top-0 end-0 w-25 h-25" 
                                     style="background: linear-gradient(135deg, #8B5CF6, #3B82F6); opacity: 0.1; 
                                            border-radius: 0 0 0 100%;"></div>
                                <div class="text-center">
                                    <div class="icon-wrapper mb-4" 
                                         style="width: 80px; height: 80px; margin: 0 auto; background: linear-gradient(135deg, #8B5CF6, #3B82F6); 
                                                border-radius: 20px; display: flex; align-items: center; justify-content: center; 
                                                box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3); transition: all 0.3s ease;">
                                        <i class="fas fa-utensils fa-3x text-white"></i>
                                    </div>
                                    <h5 class="fw-bold mb-3">Bahan </h5>
                                    <p class="text-muted">Hanya menggunakan bahan-bahan terbaik yang dipilih secara ketat untuk menjamin kualitas tertinggi</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-card h-100 p-4 rounded-4 shadow-sm animate-slide-up position-relative overflow-hidden" 
                                 style="background: white; transition: all 0.4s ease; border: 1px solid rgba(59, 130, 246, 0.1); animation-delay: 0.1s;">
                                <div class="position-absolute top-0 end-0 w-25 h-25" 
                                     style="background: linear-gradient(135deg, #3B82F6, #2563EB); opacity: 0.1; 
                                            border-radius: 0 0 0 100%;"></div>
                                <div class="text-center">
                                    <div class="icon-wrapper mb-4" 
                                         style="width: 80px; height: 80px; margin: 0 auto; background: linear-gradient(135deg, #3B82F6, #2563EB); 
                                                border-radius: 20px; display: flex; align-items: center; justify-content: center; 
                                                box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3); transition: all 0.3s ease;">
                                        <i class="fas fa-smile fa-3x text-white"></i>
                                    </div>
                                    <h5 class="fw-bold mb-3">Pelayanan Elite</h5>
                                    <p class="text-muted">Tim profesional yang terlatih untuk memberikan pengalaman service yang personalized dan memorable</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="feature-card h-100 p-4 rounded-4 shadow-sm animate-slide-up position-relative overflow-hidden" 
                                 style="background: white; transition: all 0.4s ease; border: 1px solid rgba(16, 185, 129, 0.1); animation-delay: 0.2s;">
                                <div class="position-absolute top-0 end-0 w-25 h-25" 
                                     style="background: linear-gradient(135deg, #10B981, #059669); opacity: 0.1; 
                                            border-radius: 0 0 0 100%;"></div>
                                <div class="text-center">
                                    <div class="icon-wrapper mb-4" 
                                         style="width: 80px; height: 80px; margin: 0 auto; background: linear-gradient(135deg, #10B981, #059669); 
                                                border-radius: 20px; display: flex; align-items: center; justify-content: center; 
                                                box-shadow: 0 10px 25px rgba(16, 185, 129, 0.3); transition: all 0.3s ease;">
                                        <i class="fas fa-tags fa-3x text-white"></i>
                                    </div>
                                    <h5 class="fw-bold mb-3">Harga Terjangkau</h5>
                                    <p class="text-muted">Kualitas premium dengan harga bersahabat, memberikan nilai terbaik untuk setiap transaksi</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gradient-to-r from-gray-900 to-gray-800 text-white py-12">
        <div class="container">
            <div class="row">
                <div class="col-md-4 mb-4">
                    <div class="d-flex align-items-center mb-3">
                        <div class="w-12 h-12 bg-gradient-to-br from-violet-500 to-blue-600 rounded-xl d-flex align-items-center justify-center me-3">
                            <i class="fas fa-utensils"></i>
                        </div>
                        <h3 class="fs-4 fw-bold">WARMINDO SAM.EMIR</h3>
                    </div>
                    <p class="text-gray-400 mb-4">Premium Dining Experience at ITN Malang</p>
                    <div class="d-flex gap-3">
                        <a href="#" class="text-white fs-5"><i class="fab fa-facebook"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-instagram"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-twitter"></i></a>
                        <a href="#" class="text-white fs-5"><i class="fab fa-whatsapp"></i></a>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">Quick Links</h5>
                    <ul class="list-unstyled">
                        <li class="mb-2"><a href="{{ route('home') }}" class="text-gray-400 text-decoration-none">Beranda</a></li>
                        <li class="mb-2"><a href="{{ route('public.about') }}" class="text-gray-400 text-decoration-none">Tentang</a></li>
                        <li class="mb-2"><a href="{{ route('public.products') }}" class="text-gray-400 text-decoration-none">Menu</a></li>
                        <li class="mb-2"><a href="#" class="text-gray-400 text-decoration-none">Kontak</a></li>
                    </ul>
                </div>
                <div class="col-md-4 mb-4">
                    <h5 class="fw-bold mb-3">Kontak Kami</h5>
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-map-marker-alt me-2"></i>
                        <span class="text-gray-400">Jl. Golf No.78 </span>
                    </div>
                    <div class="d-flex align-items-center mb-2">
                        <i class="fas fa-phone me-2"></i>
                        <span class="text-gray-400">(021) 123-4567</span>
                    </div>
                    <div class="d-flex align-items-center">
                        <i class="fas fa-envelope me-2"></i>
                        <span class="text-gray-400">info@warmindo-samemir.com</span>
                    </div>
                </div>
            </div>
            <hr class="border-gray-700 my-4">
            <div class="text-center">
                <p class="text-gray-500 mb-0">© 2024 WARMINDO SAM.EMIR. All rights reserved.</p>
            </div>
        </div>
    </footer>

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

    /* === Base Animation Classes === */
    .animate-fade-in { animation: fadeIn 1.2s ease-out; }
    .animate-slide-up { animation: slideUp 0.8s ease-out forwards; }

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
    
    .nav-link:hover::after,
    .nav-link.active::after {
        width: 80%;
    }
    
    .nav-link:hover,
    .nav-link.active {
        color: #8B5CF6 !important;
        transform: translateY(-2px);
    }

    /* === Content Cards === */
    .content-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        border-color: rgba(139, 92, 246, 0.2);
    }
    
    .content-card:hover .icon-wrapper {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 15px 35px rgba(139, 92, 246, 0.4);
    }

    /* === Feature Cards === */
    .feature-card:hover {
        transform: translateY(-10px);
        box-shadow: 0 20px 40px rgba(0,0,0,0.1);
        border-color: rgba(139, 92, 246, 0.2);
    }
    
    .feature-card:hover .icon-wrapper {
        transform: scale(1.1) rotate(5deg);
        box-shadow: 0 15px 35px rgba(139, 92, 246, 0.4);
    }

    /* === Gallery === */
    .thumbnail-dot {
        width: 12px;
        height: 12px;
        border-radius: 50%;
        background-color: #ddd;
        border: none;
        transition: all 0.3s ease;
    }
    
    .thumbnail-dot.active,
    .thumbnail-dot:hover {
        background: linear-gradient(135deg, #8B5CF6, #3B82F6);
        transform: scale(1.2);
    }

    /* === Hero Section Enhancements === */
    .hero-image-3d:hover {
        animation-play-state: paused;
        transform: rotateY(180deg);
    }
    
    .floating-element {
        filter: blur(1px);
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

    <!-- JavaScript untuk Gallery -->
    <script>
    // Gallery Data dari Produk Database
    const galleryImages = [
        @foreach($products as $product)
        {
            id: {{ $product->id }},
            title: "{{ $product->nama }}",
            description: "{{ $product->kategori ? $product->kategori->nama : 'Menu Premium' }} - Rp {{ number_format($product->harga_jual, 0, ',', '.') }}",
            image: "{{ $product->foto ? asset('storage/' . $product->foto) : asset('images/default-product.jpg') }}"
        },
        @endforeach
    ];

    let currentImageIndex = 0;
    let isAutoPlaying = true;
    let autoPlayInterval;

    // Initialize gallery
    document.addEventListener('DOMContentLoaded', function() {
        generateDots();
        updateGalleryDisplay();
        startAutoPlay();

        // Add hover events to gallery container
        const galleryContainer = document.querySelector('.gallery-container');
        if (galleryContainer) {
            galleryContainer.addEventListener('mouseenter', stopAutoPlay);
            galleryContainer.addEventListener('mouseleave', startAutoPlay);
        }
    });

    function generateDots() {
        const navigationContainer = document.getElementById('thumbnail-navigation');
        if (!navigationContainer) return;

        // Clear existing dots
        navigationContainer.innerHTML = '';

        // Create dots for each image
        galleryImages.forEach((image, index) => {
            const dot = document.createElement('button');
            dot.className = 'thumbnail-dot';
            dot.setAttribute('data-slide', index);
            dot.onclick = () => goToSlide(index);
            navigationContainer.appendChild(dot);
        });
    }

    function updateGalleryDisplay() {
        const currentImage = galleryImages[currentImageIndex];
        const titleElement = document.getElementById('gallery-title');
        const descriptionElement = document.getElementById('gallery-description');
        const imageElement = document.getElementById('gallery-image');
        const overlayElement = document.getElementById('gallery-overlay');

        if (titleElement) {
            titleElement.textContent = currentImage.title;
        }

        if (descriptionElement) {
            descriptionElement.textContent = currentImage.description;
        }

        // Show image if available
        if (imageElement && currentImage.image) {
            imageElement.src = currentImage.image;
            imageElement.alt = currentImage.title;
            imageElement.classList.remove('d-none');
            if (overlayElement) {
                overlayElement.classList.add('d-none');
            }
        } else {
            // Show overlay if no image
            if (imageElement) {
                imageElement.classList.add('d-none');
            }
            if (overlayElement) {
                overlayElement.classList.remove('d-none');
            }
        }

        // Update dots
        updateDots();
    }

    function updateDots() {
        const dots = document.querySelectorAll('.thumbnail-dot');
        dots.forEach((dot, index) => {
            if (index === currentImageIndex) {
                dot.classList.add('active');
            } else {
                dot.classList.remove('active');
            }
        });
    }

    function nextImage() {
        currentImageIndex = (currentImageIndex + 1) % galleryImages.length;
        updateGalleryDisplay();
    }

    function previousImage() {
        currentImageIndex = (currentImageIndex - 1 + galleryImages.length) % galleryImages.length;
        updateGalleryDisplay();
    }

    function goToSlide(index) {
        currentImageIndex = index;
        updateGalleryDisplay();
    }

    function startAutoPlay() {
        isAutoPlaying = true;
        autoPlayInterval = setInterval(nextImage, 3000);
    }

    function stopAutoPlay() {
        isAutoPlaying = false;
        if (autoPlayInterval) {
            clearInterval(autoPlayInterval);
        }
    }
    </script>
</div>
@endsection