@extends('admin.layout')

@section('title', 'Dashboard Admin')
@section('page-title', 'Dashboard')

@section('content')
    <!-- Stats Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-card-primary">
                <div class="stat-number">{{ $totalCourts }}</div>
                <div class="stat-label">Total Lapangan</div>
                <i class="fas fa-basketball-ball stat-icon"></i>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-card-success">
                <div class="stat-number">{{ $totalBookings }}</div>
                <div class="stat-label">Total Booking</div>
                <i class="fas fa-calendar-check stat-icon"></i>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-card-warning">
                <div class="stat-number">{{ $todayBookings }}</div>
                <div class="stat-label">Booking Hari Ini</div>
                <i class="fas fa-clock stat-icon"></i>
            </div>
        </div>
        
        <div class="col-xl-3 col-md-6">
            <div class="stat-card stat-card-purple">
                <div class="stat-number">Rp {{ number_format($totalRevenue, 0, ',', '.') }}</div>
                <div class="stat-label">Estimasi Pendapatan</div>
                <i class="fas fa-wallet stat-icon"></i>
            </div>
        </div>
    </div>
    
    <div class="row g-4">
        <!-- Lapangan Section -->
        <div class="col-lg-8">
            <div class="dashboard-card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="card-title">
                        <i class="fas fa-basketball-ball me-2"></i>Daftar Lapangan
                    </h5>
                    <a href="{{ route('courts.create') }}" class="btn btn-admin btn-admin-primary">
                        <i class="fas fa-plus me-1"></i> Tambah Baru
                    </a>
                </div>
                
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Nama Lapangan</th>
                                <th>Jenis</th>
                                <th>Harga</th>
                                <th>Booking</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($courts as $court)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="fw-medium">{{ $court->name }}</div>
                                    <small class="text-muted">{{ Str::limit($court->description, 50) }}</small>
                                </td>
                                <td>
                                    @php
                                        $badgeClass = [
                                            'Basket' => 'badge-primary',
                                            'Volly' => 'badge-success',
                                            'Badminton' => 'badge-warning',
                                        ][$court->type] ?? 'badge-primary';
                                    @endphp
                                    <span class="badge-admin {{ $badgeClass }}">{{ $court->type }}</span>
                                </td>
                                <td class="fw-medium">Rp {{ number_format($court->price, 0, ',', '.') }}</td>
                                <td>
                                    <span class="fw-medium">{{ $court->bookings_count ?? 0 }}</span>
                                    <small class="text-muted d-block">x booking</small>
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('courts.edit', $court->id) }}" 
                                           class="btn btn-sm btn-admin btn-admin-success">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <form action="{{ route('courts.destroy', $court->id) }}" 
                                              method="POST" 
                                              onsubmit="return confirm('Yakin ingin menghapus lapangan ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-admin btn-admin-danger">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                
                @if($courts->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-inbox fa-3x text-muted mb-3"></i>
                    <h5 class="text-muted">Belum ada lapangan</h5>
                    <a href="{{ route('courts.create') }}" class="btn btn-admin btn-admin-primary mt-2">
                        <i class="fas fa-plus me-1"></i> Tambah Lapangan Pertama
                    </a>
                </div>
                @endif
            </div>
        </div>
        
        <!-- Recent Activity -->
        <div class="col-lg-4">
            <div class="dashboard-card h-100">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="fas fa-history me-2"></i>Booking Terbaru
                    </h5>
                </div>
                
                <div class="p-3">
                    @if($recentBookings->isEmpty())
                    <div class="text-center py-4">
                        <i class="fas fa-calendar-times fa-2x text-muted mb-3"></i>
                        <p class="text-muted mb-0">Belum ada booking</p>
                    </div>
                    @else
                    <div class="list-group list-group-flush">
                        @foreach($recentBookings as $booking)
                        <div class="list-group-item border-0 px-0 py-3">
                            <div class="d-flex justify-content-between align-items-start mb-1">
                                <div>
                                    <h6 class="fw-medium mb-1">{{ $booking->customer_name }}</h6>
                                    <small class="text-muted">
                                        <i class="fas fa-phone me-1"></i>{{ $booking->customer_phone }}
                                    </small>
                                </div>
                                <small class="text-muted">{{ $booking->created_at->format('H:i') }}</small>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge-admin badge-primary">{{ $booking->court->type }}</span>
                                <small>{{ $booking->created_at->format('d M Y') }}</small>
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <div class="text-center mt-3">
                        <a href="{{ route('admin.bookings') }}" class="btn btn-admin btn-admin-primary btn-sm">
                            Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                        </a>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions -->
    <div class="row g-4 mt-2">
        <div class="col-12">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="fas fa-bolt me-2"></i>Aksi Cepat
                    </h5>
                </div>
                
                <div class="p-3">
                    <div class="row g-3">
                        <div class="col-md-3 col-6">
                            <a href="{{ route('courts.create') }}" class="dashboard-action-btn">
                                <div class="text-center p-4 border rounded-3 hover-shadow">
                                    <div class="bg-primary bg-opacity-10 p-3 rounded-circle d-inline-flex mb-3">
                                        <i class="fas fa-plus text-primary fa-lg"></i>
                                    </div>
                                    <h6 class="fw-medium mb-0">Tambah Lapangan</h6>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-3 col-6">
                            <a href="{{ route('admin.bookings') }}" class="dashboard-action-btn">
                                <div class="text-center p-4 border rounded-3 hover-shadow">
                                    <div class="bg-success bg-opacity-10 p-3 rounded-circle d-inline-flex mb-3">
                                        <i class="fas fa-list text-success fa-lg"></i>
                                    </div>
                                    <h6 class="fw-medium mb-0">Lihat Booking</h6>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-3 col-6">
                            <a href="{{ route('home') }}" target="_blank" class="dashboard-action-btn">
                                <div class="text-center p-4 border rounded-3 hover-shadow">
                                    <div class="bg-warning bg-opacity-10 p-3 rounded-circle d-inline-flex mb-3">
                                        <i class="fas fa-eye text-warning fa-lg"></i>
                                    </div>
                                    <h6 class="fw-medium mb-0">Preview Website</h6>
                                </div>
                            </a>
                        </div>
                        
                        <div class="col-md-3 col-6">
                            <form action="{{ route('admin.logout') }}" method="POST" id="quickLogout">
                                @csrf
                                <a href="#" onclick="event.preventDefault(); document.getElementById('quickLogout').submit();" class="dashboard-action-btn">
                                    <div class="text-center p-4 border rounded-3 hover-shadow">
                                        <div class="bg-danger bg-opacity-10 p-3 rounded-circle d-inline-flex mb-3">
                                            <i class="fas fa-sign-out-alt text-danger fa-lg"></i>
                                        </div>
                                        <h6 class="fw-medium mb-0">Logout</h6>
                                    </div>
                                </a>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <style>
        .dashboard-action-btn {
            text-decoration: none;
            color: inherit;
        }
        
        .dashboard-action-btn:hover .hover-shadow {
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            transform: translateY(-2px);
            transition: all 0.3s;
        }
        
        .hover-shadow {
            transition: all 0.3s;
        }
        
        .list-group-item {
            border-left: none;
            border-right: none;
        }
        
        .list-group-item:first-child {
            border-top: none;
        }
        
        .list-group-item:last-child {
            border-bottom: none;
        }
    </style>
@endsection