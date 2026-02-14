@extends('admin.layout')

@section('title', 'Data Booking')
@section('page-title', 'Data Booking')

@section('content')
    <!-- Filters -->
    <div class="dashboard-card mb-4">
        <div class="p-3">
            <form action="{{ route('admin.bookings') }}" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label for="date" class="form-label">Filter Tanggal</label>
                    <input type="date" class="form-control" id="date" name="date" 
                           value="{{ request('date') }}">
                </div>
                <div class="col-md-3">
                    <label for="type" class="form-label">Jenis Lapangan</label>
                    <select class="form-select" id="type" name="type">
                        <option value="">Semua</option>
                        <option value="Basket" {{ request('type') == 'Basket' ? 'selected' : '' }}>Basket</option>
                        <option value="Volly" {{ request('type') == 'Volly' ? 'selected' : '' }}>Volly</option>
                        <option value="Badminton" {{ request('type') == 'Badminton' ? 'selected' : '' }}>Badminton</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label for="search" class="form-label">Cari Nama/No. HP</label>
                    <input type="text" class="form-control" id="search" name="search" 
                           placeholder="Cari..." value="{{ request('search') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <div class="d-flex gap-2 w-100">
                        <button type="submit" class="btn btn-admin btn-admin-primary flex-fill">
                            <i class="fas fa-filter me-1"></i> Filter
                        </button>
                        <a href="{{ route('admin.bookings') }}" class="btn btn-admin btn-admin-warning">
                            <i class="fas fa-redo"></i>
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
    
    <!-- Success Message -->
    @if(session('success'))
        <div class="alert-admin alert alert-success">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
        </div>
    @endif
    
    <!-- Bookings Table -->
    <div class="dashboard-card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="card-title">
                <i class="fas fa-calendar-check me-2"></i>Daftar Booking
                <span class="badge-admin badge-primary ms-2">{{ $bookings->total() }}</span>
            </h5>
            
            @if(request()->hasAny(['date', 'type', 'search']))
            <div class="text-muted small">
                Menampilkan hasil filter
                @if(request('date'))
                    • Tanggal: {{ request('date') }}
                @endif
                @if(request('type'))
                    • Jenis: {{ request('type') }}
                @endif
                @if(request('search'))
                    • Pencarian: "{{ request('search') }}"
                @endif
            </div>
            @endif
        </div>
        
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Nama Pemesan</th>
                        <th>No. WhatsApp</th>
                        <th>Lapangan</th>
                        <th>Jenis</th>
                        <th>Waktu Booking</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($bookings as $booking)
                    <tr>
                        <td>{{ ($bookings->currentPage() - 1) * $bookings->perPage() + $loop->iteration }}</td>
                        <td>
                            <div class="fw-medium">{{ $booking->customer_name }}</div>
                            <small class="text-muted">ID: {{ $booking->id }}</small>
                        </td>
                        <td>
                            <a href="https://wa.me/62{{ substr($booking->customer_phone, 1) }}" 
                               target="_blank" 
                               class="text-decoration-none">
                                <i class="fab fa-whatsapp text-success me-1"></i>
                                {{ $booking->customer_phone }}
                            </a>
                        </td>
                        <td>
                            <div class="fw-medium">{{ $booking->court->name }}</div>
                            <small class="text-muted">Rp {{ number_format($booking->court->price, 0, ',', '.') }}/jam</small>
                        </td>
                        <td>
                            @php
                                $badgeClass = [
                                    'Basket' => 'badge-primary',
                                    'Volly' => 'badge-success',
                                    'Badminton' => 'badge-warning',
                                ][$booking->court->type] ?? 'badge-primary';
                            @endphp
                            <span class="badge-admin {{ $badgeClass }}">{{ $booking->court->type }}</span>
                        </td>
                        <td>
                            <div class="fw-medium">{{ $booking->created_at->format('d M Y') }}</div>
                            <small class="text-muted">{{ $booking->created_at->format('H:i:s') }}</small>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <button type="button" 
                                        class="btn btn-sm btn-admin btn-admin-success" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#detailModal{{ $booking->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                
                                <form action="{{ route('admin.bookings.destroy', $booking->id) }}" 
                                      method="POST" 
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus booking ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-admin btn-admin-danger">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                            
                            <!-- Detail Modal -->
                            <div class="modal fade" id="detailModal{{ $booking->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Detail Booking</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                <div class="col-6 mb-3">
                                                    <label class="form-label text-muted">Nama Pemesan</label>
                                                    <div class="fw-medium">{{ $booking->customer_name }}</div>
                                                </div>
                                                <div class="col-6 mb-3">
                                                    <label class="form-label text-muted">No. WhatsApp</label>
                                                    <div class="fw-medium">{{ $booking->customer_phone }}</div>
                                                </div>
                                                <div class="col-6 mb-3">
                                                    <label class="form-label text-muted">Lapangan</label>
                                                    <div class="fw-medium">{{ $booking->court->name }}</div>
                                                </div>
                                                <div class="col-6 mb-3">
                                                    <label class="form-label text-muted">Jenis</label>
                                                    <div>
                                                        <span class="badge-admin {{ $badgeClass }}">
                                                            {{ $booking->court->type }}
                                                        </span>
                                                    </div>
                                                </div>
                                                <div class="col-6 mb-3">
                                                    <label class="form-label text-muted">Harga</label>
                                                    <div class="fw-medium">
                                                        Rp {{ number_format($booking->court->price, 0, ',', '.') }}/jam
                                                    </div>
                                                </div>
                                                <div class="col-6 mb-3">
                                                    <label class="form-label text-muted">Waktu Booking</label>
                                                    <div class="fw-medium">{{ $booking->created_at->format('d M Y H:i:s') }}</div>
                                                </div>
                                                <div class="col-12 mb-3">
                                                    <label class="form-label text-muted">Deskripsi Lapangan</label>
                                                    <div>{{ $booking->court->description }}</div>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <a href="https://wa.me/62{{ substr($booking->customer_phone, 1) }}" 
                                               target="_blank" 
                                               class="btn btn-admin btn-admin-success">
                                                <i class="fab fa-whatsapp me-1"></i> Hubungi via WhatsApp
                                            </a>
                                            <button type="button" class="btn btn-admin btn-admin-primary" data-bs-dismiss="modal">
                                                Tutup
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Tidak ada data booking</h5>
                            @if(request()->hasAny(['date', 'type', 'search']))
                            <a href="{{ route('admin.bookings') }}" class="btn btn-admin btn-admin-primary mt-2">
                                <i class="fas fa-redo me-1"></i> Reset Filter
                            </a>
                            @endif
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        <!-- Pagination -->
        @if($bookings->hasPages())
        <div class="card-footer">
            <div class="d-flex justify-content-center">
                {{ $bookings->links() }}
            </div>
        </div>
        @endif
    </div>
    
    <!-- Stats Summary -->
    <div class="row g-4 mt-4">
        <div class="col-md-4">
            <div class="dashboard-card">
                <div class="p-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-primary bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-calendar-day text-primary fa-lg"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0">{{ $todayCount }}</h3>
                            <small class="text-muted">Booking Hari Ini</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="dashboard-card">
                <div class="p-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-success bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-basketball-ball text-success fa-lg"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0">{{ $basketCount }}</h3>
                            <small class="text-muted">Booking Basket</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="dashboard-card">
                <div class="p-3">
                    <div class="d-flex align-items-center">
                        <div class="bg-warning bg-opacity-10 p-3 rounded-circle me-3">
                            <i class="fas fa-chart-line text-warning fa-lg"></i>
                        </div>
                        <div>
                            <h3 class="fw-bold mb-0">{{ $bookings->total() }}</h3>
                            <small class="text-muted">Total Semua Booking</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection