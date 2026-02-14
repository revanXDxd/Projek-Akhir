@extends('admin.layout')

@section('title', 'Tambah Lapangan')
@section('page-title', 'Tambah Lapangan Baru')

@section('content')
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="dashboard-card">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="fas fa-plus-circle me-2"></i>Form Tambah Lapangan
                    </h5>
                    <small class="text-muted">Isi data lapangan dengan lengkap</small>
                </div>
                
                <div class="p-4">
                    <form action="{{ route('courts.store') }}" method="POST">
                        @csrf
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label for="name" class="form-label">Nama Lapangan</label>
                                <input type="text" class="form-control" id="name" name="name" 
                                       value="{{ old('name') }}" required
                                       placeholder="Contoh: Lapangan Basket Utama">
                                @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="type" class="form-label">Jenis Lapangan</label>
                                <select class="form-select" id="type" name="type" required>
                                    <option value="">Pilih Jenis</option>
                                    <option value="Basket" {{ old('type') == 'Basket' ? 'selected' : '' }}>
                                        Basket
                                    </option>
                                    <option value="Volly" {{ old('type') == 'Volly' ? 'selected' : '' }}>
                                        Volly
                                    </option>
                                    <option value="Badminton" {{ old('type') == 'Badminton' ? 'selected' : '' }}>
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
                                           value="{{ old('price') }}" required min="0"
                                           placeholder="Contoh: 150000">
                                </div>
                                @error('price')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="capacity" class="form-label">Kapasitas (Orang)</label>
                                <input type="number" class="form-control" id="capacity" name="capacity" 
                                       value="{{ old('capacity') }}" min="1"
                                       placeholder="Contoh: 10">
                                @error('capacity')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12">
                                <label for="description" class="form-label">Deskripsi</label>
                                <textarea class="form-control" id="description" name="description" 
                                          rows="4" placeholder="Deskripsi fasilitas lapangan...">{{ old('description') }}</textarea>
                                @error('description')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-12">
                                <label for="facilities" class="form-label">Fasilitas</label>
                                <div class="row g-2">
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="facilities[]" value="Pencahayaan LED" id="facility1">
                                            <label class="form-check-label" for="facility1">
                                                Pencahayaan LED
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="facilities[]" value="Kamar Mandi" id="facility2">
                                            <label class="form-check-label" for="facility2">
                                                Kamar Mandi
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="facilities[]" value="Parkir Luas" id="facility3">
                                            <label class="form-check-label" for="facility3">
                                                Parkir Luas
                                            </label>
                                        </div>
                                    </div>
                                    <div class="col-md-3">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" name="facilities[]" value="Kantin" id="facility4">
                                            <label class="form-check-label" for="facility4">
                                                Kantin
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="col-12 mt-4">
                                <div class="d-flex justify-content-between">
                                    <a href="{{ route('admin.dashboard') }}" class="btn btn-admin btn-admin-warning">
                                        <i class="fas fa-arrow-left me-1"></i> Kembali
                                    </a>
                                    <button type="submit" class="btn btn-admin btn-admin-primary">
                                        <i class="fas fa-save me-1"></i> Simpan Lapangan
                                    </button>
                                </div>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
            
            <!-- Preview Card -->
            <div class="dashboard-card mt-4">
                <div class="card-header">
                    <h5 class="card-title">
                        <i class="fas fa-eye me-2"></i>Preview Lapangan
                    </h5>
                </div>
                <div class="p-4">
                    <div class="text-center">
                        <i class="fas fa-image fa-3x text-muted mb-3"></i>
                        <p class="text-muted mb-0">Preview akan tampil setelah data disimpan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection