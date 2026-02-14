@extends('layouts.app')

@section('title', 'Home')

@section('content')
    <!-- Hero Section -->
    <section class="hero-section" id="home">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 animate-fade-in">
                    <h1 class="hero-title">Booking Lapangan Olahraga<br>Lebih Mudah & Cepat</h1>
                    <p class="hero-subtitle">
                        Temukan lapangan favorit Anda dan booking langsung via WhatsApp. 
                        Pengalaman booking yang modern, aman, dan terpercaya.
                    </p>
                    <a href="#courts" class="btn btn-primary btn-lg">
                        <i class="fas fa-search me-2"></i> Cari Lapangan
                    </a>
                </div>
                <div class="col-lg-6 text-center animate-fade-in" style="animation-delay: 0.2s;">
                    <img src="https://images.unsplash.com/photo-1575361204480-aadea25e6e68?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&q=80" 
                         alt="Sports" 
                         class="img-fluid rounded-3 shadow-lg"
                         style="max-height: 400px;">
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-4">
                <div class="col-md-3 col-6">
                    <div class="stats-card">
                        <div class="stats-number">{{ $courts->count() }}+</div>
                        <p>Lapangan Tersedia</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stats-card">
                        <div class="stats-number">3</div>
                        <p>Jenis Olahraga</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stats-card">
                        <div class="stats-number">24/7</div>
                        <p>Booking Online</p>
                    </div>
                </div>
                <div class="col-md-3 col-6">
                    <div class="stats-card">
                        <div class="stats-number">100%</div>
                        <p>WhatsApp Booking</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Courts Section -->
    <section id="courts" class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Pilih Lapangan Favorit Anda</h2>
                <p class="text-muted">Tersedia berbagai jenis lapangan dengan fasilitas terbaik</p>
            </div>

            <div class="row g-4">
                @foreach($courts as $court)
                    @php
                        // Gambar dari Unsplash untuk setiap jenis lapangan
                        $images = [
                            'Basket' => 'https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80',
                            'Volly' => 'https://images.unsplash.com/photo-1531669411928-d2722f4f2a1a?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80',
                            'Badminton' => 'https://images.unsplash.com/photo-1554386696-fb5d17fcd5e5?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80',
                        ];
                        
                        $badgeClasses = [
                            'Basket' => 'badge-basket',
                            'Volly' => 'badge-volly',
                            'Badminton' => 'badge-badminton',
                        ];
                        
                        $image = $images[$court->type] ?? 'https://images.unsplash.com/photo-1549060279-7e168fce7090?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80';
                    @endphp
                    
                    <div class="col-lg-4 col-md-6">
                        <div class="court-card h-100">
                            <div class="position-relative overflow-hidden">
                                <img src="{{ $image }}" 
                                     class="court-image" 
                                     alt="{{ $court->name }}">
                                <div class="court-badge {{ $badgeClasses[$court->type] }}">
                                    {{ $court->type }}
                                </div>
                            </div>
                            
                            <div class="card-body p-4">
                                <h4 class="card-title fw-bold mb-2">{{ $court->name }}</h4>
                                <p class="card-text text-muted mb-3">
                                    {{ Str::limit($court->description, 100) }}
                                </p>
                                
                                <div class="d-flex justify-content-between align-items-center mb-4">
                                    <div>
                                        <span class="price-tag">
                                            Rp {{ number_format($court->price, 0, ',', '.') }}/jam
                                        </span>
                                    </div>
                                    <div class="text-warning">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                    </div>
                                </div>
                                
                                <a href="{{ route('court.detail', $court->id) }}" 
                                   class="btn btn-primary w-100 booking-btn">
                                    <i class="fas fa-calendar-alt me-2"></i> Booking Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Kenapa Memilih SportHub?</h2>
                <p class="text-muted">Kami memberikan pengalaman booking terbaik untuk Anda</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-3 col-md-6">
                    <div class="text-center p-4 feature-item">
                        <div class="feature-icon mx-auto">
                            <i class="fas fa-bolt"></i>
                        </div>
                        <h4 class="fw-bold mt-3">Booking Cepat</h4>
                        <p class="text-muted">Hanya 3 klik untuk booking langsung via WhatsApp</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="text-center p-4 feature-item">
                        <div class="feature-icon mx-auto">
                            <i class="fas fa-shield-alt"></i>
                        </div>
                        <h4 class="fw-bold mt-3">Aman & Terpercaya</h4>
                        <p class="text-muted">Transaksi aman dengan konfirmasi langsung ke admin</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="text-center p-4 feature-item">
                        <div class="feature-icon mx-auto">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h4 class="fw-bold mt-3">24/7 Tersedia</h4>
                        <p class="text-muted">Booking kapan saja, kapan pun Anda butuhkan</p>
                    </div>
                </div>
                
                <div class="col-lg-3 col-md-6">
                    <div class="text-center p-4 feature-item">
                        <div class="feature-icon mx-auto">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h4 class="fw-bold mt-3">Support 24 Jam</h4>
                        <p class="text-muted">Tim kami siap membantu Anda kapan saja</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- How to Book Section -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Cara Booking Mudah</h2>
                <p class="text-muted">Hanya 3 langkah sederhana untuk booking lapangan</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-4">
                    <div class="text-center p-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" 
                             style="width: 80px; height: 80px;">
                            <span class="text-white fw-bold display-6">1</span>
                        </div>
                        <h4 class="fw-bold">Pilih Lapangan</h4>
                        <p class="text-muted">Cari dan pilih lapangan sesuai kebutuhan Anda</p>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="text-center p-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" 
                             style="width: 80px; height: 80px;">
                            <span class="text-white fw-bold display-6">2</span>
                        </div>
                        <h4 class="fw-bold">Isi Form Booking</h4>
                        <p class="text-muted">Isi data diri Anda dengan lengkap</p>
                    </div>
                </div>
                
                <div class="col-lg-4">
                    <div class="text-center p-4">
                        <div class="bg-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-4" 
                             style="width: 80px; height: 80px;">
                            <span class="text-white fw-bold display-6">3</span>
                        </div>
                        <h4 class="fw-bold">Konfirmasi via WhatsApp</h4>
                        <p class="text-muted">Langsung terhubung ke WhatsApp untuk konfirmasi</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container text-center">
            <h2 class="display-5 fw-bold mb-4">Siap Berolahraga Hari Ini?</h2>
            <p class="lead mb-4 opacity-90">
                Jangan lewatkan kesempatan untuk booking lapangan favorit Anda. 
                Nikmati pengalaman berolahraga yang lebih baik bersama SportHub.
            </p>
            <a href="#courts" class="btn btn-light btn-lg">
                <i class="fas fa-calendar-check me-2"></i> Booking Sekarang
            </a>
        </div>
    </section>

    <!-- Sports Gallery -->
    <section class="py-5">
        <div class="container">
            <div class="text-center mb-5">
                <h2 class="display-5 fw-bold mb-3">Galeri Lapangan</h2>
                <p class="text-muted">Lihat fasilitas lapangan kami yang modern</p>
            </div>
            
            <div class="row g-3">
                <div class="col-lg-4 col-md-6">
                    <img src="https://images.unsplash.com/photo-1519861531473-920034658307?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80" 
                         class="img-fluid rounded-3 shadow" 
                         alt="Basket Court">
                </div>
                <div class="col-lg-4 col-md-6">
                    <img src="https://images.unsplash.com/photo-1595435934247-5d33b7f92c70?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80" 
                         class="img-fluid rounded-3 shadow" 
                         alt="Volleyball Court">
                </div>
                <div class="col-lg-4 col-md-6">
                    <img src="https://images.unsplash.com/photo-1626248801371-f9e5d03a11c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=400&q=80" 
                         class="img-fluid rounded-3 shadow" 
                         alt="Badminton Court">
                </div>
            </div>
        </div>
    </section>
@endsection