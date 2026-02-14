@extends('admin.layout')

@section('title', 'Edit Lapangan')
@section('page-title', 'Edit Lapangan')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="fas fa-edit me-2"></i>Edit Data Lapangan
                    </h5>
                    <small class="text-muted">Ubah data lapangan yang diperlukan</small>
                </div>
                
                <div class="p-4">
                    <form action="{{ route('courts.update', $court->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nama Lapangan</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="{{ old('name', $court->name) }}" required>
                                @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="type" class="form-label">Jenis Lapangan</label>
                                <select class="form-select" id="type" name="type" required>
                                    <option value="Basket" {{ $court->type == 'Basket' ? 'selected' : '' }}>
                                        Basket
                                    </option>
                                    <option value="Volly" {{ $court->type == 'Volly' ? 'selected' : '' }}>
                                        Volly
                                    </option>
                                    <option value="Badminton" {{ $court->type == 'Badminton' ? 'selected' : '' }}>
                                        Badminton
                                    </option>
                                </select>
                                @error('type')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="price" class="form-label">Harga per Jam (Rp)</label>
                                <div class="input-group">
                                    <span class="input-group-text">Rp</span>
                                    <input type="number" class="form-control" id="price" name="price" 
                                           value="{{ old('price', $court->price) }}" required min="0">
                                </div>
                                @error('price')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="capacity" class="form-label">Kapasitas (Orang)</label>
                                <input type="number" class="form-control" id="capacity" name="capacity" 
                                       value="{{ old('capacity', $court->capacity ?? '') }}" min="1">
                                @error('capacity')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="description" name="description" 
                                          rows="4">{{ old('description', $court->description) }}</textarea>
                                @error('description')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12 mt-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <span class="text-muted me-3">ID: {{ $court->id }}</span>
                                        <span class="text-muted">Dibuat: {{ $court->created_at->format('d M Y') }}</span>
                                    </div>
                                    <div class="d-flex gap-2">
                                        <a href="{{ route('admin.dashboard') }}" class="btn btn-admin btn-admin-warning">
                                            <i class="fas fa-times me-1"></i> Batal
                                        </a>
                                        <button type="submit" class="btn btn-admin btn-admin-primary">
                                            <i class="fas fa-save me-1"></i> Update Lapangan
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Court Stats -->
            <div class="dashboard-card mt-4">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="fas fa-chart-bar me-2"></i>Statistik Lapangan
                    </h5>
                </div>
                <div class="p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="bg-light p-3 rounded-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted">Total Booking</small>
                                        <h4 class="fw-bold mb-0">{{ $court->bookings_count ?? 0 }}</h4>
                                    </div>
                                    <div class="bg-primary bg-opacity-10 p-2 rounded">
                                        <i class="fas fa-calendar-check text-primary"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="bg-light p-3 rounded-3">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <small class="text-muted">Estimasi Pendapatan</small>
                                        <h4 class="fw-bold mb-0">Rp {{ number_format(($court->bookings_count ?? 0) * $court->price, 0, ',', '.') }}</h4>
                                    </div>
                                    <div class="bg-success bg-opacity-10 p-2 rounded">
                                        <i class="fas fa-wallet text-success"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection