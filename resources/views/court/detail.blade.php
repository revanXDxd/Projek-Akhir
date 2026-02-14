@extends('layouts.app')

@section('title', $court->name)

@section('content')
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
            <li class="breadcrumb-item"><a href="{{ route('home') }}#courts">Lapangan</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $court->name }}</li>
        </ol>
    </nav>

    <!-- Court Detail Section -->
    <section class="py-5">
        <div class="container">
            <div class="row g-5">
                <!-- Court Images -->
                <div class="col-lg-7">
                    @php
                        // Gambar dari Unsplash untuk setiap jenis lapangan (3 gambar per jenis)
                        $imageSets = [
                            'Basket' => [
                                'https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                'https://images.unsplash.com/photo-1519861531473-920034658307?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                'https://images.unsplash.com/photo-1525946549228-596740434648?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                            ],
                            'Volly' => [
                                'https://images.unsplash.com/photo-1531669411928-d2722f4f2a1a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                'https://images.unsplash.com/photo-1595435934247-5d33b7f92c70?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                'https://images.unsplash.com/photo-1551632811-561732d1e306?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                            ],
                            'Badminton' => [
                                'https://images.unsplash.com/photo-1554386696-fb5d17fcd5e5?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                'https://images.unsplash.com/photo-1626248801371-f9e5d03a11c0?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                                'https://images.unsplash.com/photo-1516042439977-4ef72d57bb1c?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                            ],
                        ];
                        
                        $courtImages = $imageSets[$court->type] ?? [
                            'https://images.unsplash.com/photo-1549060279-7e168fce7090?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1575361204480-aadea25e6e68?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                            'https://images.unsplash.com/photo-1518611012118-696072aa579a?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80',
                        ];
                    @endphp
                    
                    <div class="main-image mb-4">
                        <img src="{{ $courtImages[0] }}" 
                             id="mainImage" 
                             class="img-fluid rounded-3 shadow-lg w-100" 
                             alt="{{ $court->name }}"
                             style="height: 400px; object-fit: cover;">
                    </div>
                    
                    <div class="image-thumbnails d-flex gap-3">
                        @foreach($courtImages as $index => $image)
                            <img src="{{ $image }}" 
                                 class="img-thumbnail {{ $index == 0 ? 'active' : '' }}" 
                                 style="width: 120px; height: 80px; object-fit: cover; cursor: pointer;"
                                 onclick="changeImage('{{ $image }}', this)"
                                 alt="Thumbnail {{ $index + 1 }}">
                        @endforeach
                    </div>
                </div>
                
                <!-- Court Info & Booking Form -->
                <div class="col-lg-5">
                    <div class="card border-0 shadow-lg rounded-3">
                        <div class="card-body p-4">
                            <!-- Court Header -->
                            <div class="d-flex justify-content-between align-items-start mb-4">
                                <div>
                                    @php
                                        $badgeClasses = [
                                            'Basket' => 'badge-basket',
                                            'Volly' => 'badge-volly',
                                            'Badminton' => 'badge-badminton',
                                        ];
                                    @endphp
                                    <span class="court-badge {{ $badgeClasses[$court->type] }} mb-2">
                                        {{ $court->type }}
                                    </span>
                                    <h2 class="fw-bold mb-2">{{ $court->name }}</h2>
                                    <div class="text-warning mb-3">
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star"></i>
                                        <i class="fas fa-star-half-alt"></i>
                                        <span class="text-muted ms-2">(4.5/5.0)</span>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <div class="price-tag fs-4">
                                        Rp {{ number_format($court->price, 0, ',', '.') }}<small>/jam</small>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Court Details -->
                            <div class="mb-4">
                                <h5 class="fw-bold mb-3">Deskripsi Lapangan</h5>
                                <p class="text-muted">{{ $court->description }}</p>
                                
                                <div class="row mt-4">
                                    <div class="col-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                                <i class="fas fa-ruler-combined text-primary"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Ukuran</small>
                                                <strong>Standar Internasional</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                                <i class="fas fa-lightbulb text-primary"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Pencahayaan</small>
                                                <strong>LED Full Bright</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                                <i class="fas fa-clock text-primary"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Waktu Operasional</small>
                                                <strong>06:00 - 22:00 WIB</strong>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-6 mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                                <i class="fas fa-users text-primary"></i>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Kapasitas</small>
                                                <strong>{{ $court->capacity ?? '10' }} Orang</strong>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Booking Form -->
                            <div class="booking-form">
                                <h5 class="fw-bold mb-3">Form Booking</h5>
                                
                                @if(session('success'))
                                    <div class="alert alert-success">{{ session('success') }}</div>
                                @endif
                                
                                <form action="{{ route('court.booking', $court->id) }}" method="POST">
                                    @csrf
                                    
                                    <div class="mb-3">
                                        <label for="customer_name" class="form-label fw-medium">
                                            <i class="fas fa-user me-2"></i>Nama Lengkap
                                        </label>
                                        <input type="text" 
                                               class="form-control form-control-lg" 
                                               id="customer_name" 
                                               name="customer_name" 
                                               placeholder="Masukkan nama lengkap"
                                               required>
                                    </div>
                                    
                                    <div class="mb-4">
                                        <label for="customer_phone" class="form-label fw-medium">
                                            <i class="fas fa-phone-alt me-2"></i>Nomor WhatsApp
                                        </label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light">
                                                +62
                                            </span>
                                            <input type="text" 
                                                   class="form-control form-control-lg" 
                                                   id="customer_phone" 
                                                   name="customer_phone" 
                                                   placeholder="81234567890"
                                                   required>
                                        </div>
                                        <small class="text-muted">Pastikan nomor aktif untuk konfirmasi booking</small>
                                    </div>
                                    
                                    <button type="submit" class="btn btn-primary btn-lg w-100 py-3">
                                        <i class="fab fa-whatsapp me-2"></i> Booking via WhatsApp
                                    </button>
                                    
                                    <div class="alert alert-info mt-3">
                                        <div class="d-flex">
                                            <i class="fas fa-info-circle me-2 mt-1"></i>
                                            <div>
                                                <small>
                                                    Anda akan diarahkan ke WhatsApp untuk konfirmasi booking dengan admin.
                                                    Data Anda akan tersimpan di sistem kami.
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Features Section -->
    <section class="py-5 bg-light">
        <div class="container">
            <div class="text-center mb-5">
                <h3 class="fw-bold">Fasilitas Lapangan</h3>
                <p class="text-muted">Nikmati berbagai fasilitas terbaik kami</p>
            </div>
            
            <div class="row g-4">
                <div class="col-md-4">
                    <div class="text-center p-4 bg-white rounded-3 shadow-sm">
                        <div class="feature-icon-sm mb-3">
                            <i class="fas fa-shower text-primary fa-2x"></i>
                        </div>
                        <h5>Kamar Mandi</h5>
                        <p class="text-muted small">Kamar mandi bersih dan nyaman</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="text-center p-4 bg-white rounded-3 shadow-sm">
                        <div class="feature-icon-sm mb-3">
                            <i class="fas fa-parking text-primary fa-2x"></i>
                        </div>
                        <h5>Parkir Luas</h5>
                        <p class="text-muted small">Area parkir yang aman dan luas</p>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="text-center p-4 bg-white rounded-3 shadow-sm">
                        <div class="feature-icon-sm mb-3">
                            <i class="fas fa-utensils text-primary fa-2x"></i>
                        </div>
                        <h5>Kantin</h5>
                        <p class="text-muted small">Kantin dengan makanan dan minuman</p>
                    </div>
                </div>
            </div>
        </div>
    </section>
    
    <!-- Related Courts -->
    <section class="py-5">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h3 class="fw-bold">Lapangan Lainnya</h3>
                <a href="{{ route('home') }}#courts" class="btn btn-outline-primary">
                    Lihat Semua <i class="fas fa-arrow-right ms-2"></i>
                </a>
            </div>
            
            <div class="row g-4">
                @php
                    $relatedCourts = App\Models\Court::where('id', '!=', $court->id)
                        ->where('type', $court->type)
                        ->limit(3)
                        ->get();
                        
                    if ($relatedCourts->isEmpty()) {
                        $relatedCourts = App\Models\Court::where('id', '!=', $court->id)
                            ->limit(3)
                            ->get();
                    }
                @endphp
                
                @foreach($relatedCourts as $relatedCourt)
                    @php
                        $images = [
                            'Basket' => 'https://images.unsplash.com/photo-1546519638-68e109498ffc?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=300&q=80',
                            'Volly' => 'https://images.unsplash.com/photo-1531669411928-d2722f4f2a1a?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=300&q=80',
                            'Badminton' => 'https://images.unsplash.com/photo-1554386696-fb5d17fcd5e5?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=300&q=80',
                        ];
                        
                        $badgeClasses = [
                            'Basket' => 'badge-basket',
                            'Volly' => 'badge-volly',
                            'Badminton' => 'badge-badminton',
                        ];
                        
                        $image = $images[$relatedCourt->type] ?? 'https://images.unsplash.com/photo-1549060279-7e168fce7090?ixlib=rb-4.0.3&auto=format&fit=crop&w=600&h=300&q=80';
                    @endphp
                    
                    <div class="col-lg-4 col-md-6">
                        <div class="court-card h-100">
                            <img src="{{ $image }}" 
                                 class="court-image" 
                                 alt="{{ $relatedCourt->name }}">
                            <div class="card-body p-3">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h5 class="fw-bold mb-0">{{ $relatedCourt->name }}</h5>
                                    <span class="court-badge-sm {{ $badgeClasses[$relatedCourt->type] }}">
                                        {{ $relatedCourt->type }}
                                    </span>
                                </div>
                                <p class="text-muted small mb-3">
                                    {{ Str::limit($relatedCourt->description, 60) }}
                                </p>
                                <div class="d-flex justify-content-between align-items-center">
                                    <span class="price-tag-sm">
                                        Rp {{ number_format($relatedCourt->price, 0, ',', '.') }}
                                    </span>
                                    <a href="{{ route('court.detail', $relatedCourt->id) }}" 
                                       class="btn btn-sm btn-outline-primary">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>
    
    <style>
        .court-badge-sm {
            padding: 3px 10px;
            border-radius: 15px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        
        .price-tag-sm {
            background: var(--accent);
            color: white;
            padding: 3px 10px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 0.9rem;
        }
        
        .feature-icon-sm {
            width: 60px;
            height: 60px;
            background: rgba(37, 99, 235, 0.1);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
        }
        
        .img-thumbnail.active {
            border-color: var(--primary);
            border-width: 2px;
        }
    </style>
    
    <script>
        function changeImage(src, element) {
            document.getElementById('mainImage').src = src;
            
            // Remove active class from all thumbnails
            document.querySelectorAll('.img-thumbnail').forEach(img => {
                img.classList.remove('active');
            });
            
            // Add active class to clicked thumbnail
            element.classList.add('active');
        }
    </script>
@endsection