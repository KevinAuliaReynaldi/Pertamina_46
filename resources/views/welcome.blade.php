@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container">
    <!-- Hero Section -->
    <div class="row align-items-center min-vh-80">
        <div class="col-lg-6">
            <h1 class="display-5 fw-bold text-dark mb-4">
                SELAMAT DATANG DI <br>
                <span class="text-pertamina-red">PERTAMINA 46</span>
            </h1>
            <p class="lead mb-4 text-secondary fs-6">
                Penyedia bahan bakar berkualitas tinggi dengan standar internasional. 
                Memberikan performa optimal untuk kendaraan Anda dengan berbagai pilihan produk terbaik.
            </p>
            <a href="{{ route('products.index') }}" class="btn btn-pertamina btn-lg px-4 shadow-sm">
                <i class="fas fa-gas-pump me-2"></i>Lihat Produk Kami
            </a>
        </div>
        <div class="col-lg-6 text-center">
            <img src="{{ asset('images/pertamina-logo.png') }}" 
                 alt="Pertamina 46" 
                 class="img-fluid"
                 style="max-height: 300px;"
                 onerror="this.src='https://via.placeholder.com/400x300/CC0000/FFFFFF?text=PERTAMINA+46'">
        </div>
    </div>

    <!-- Features Section -->
    <div class="row mt-5 pt-4">
        <div class="col-12 text-center mb-4">
            <h2 class="text-dark h3">MENGAPA MEMILIH KAMI?</h2>
            <p class="text-muted">Keunggulan yang membuat kami menjadi pilihan terbaik</p>
        </div>
        
        <div class="col-md-4 text-center mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="text-pertamina-red mb-3">
                        <i class="fas fa-award fa-2x"></i>
                    </div>
                    <h5 class="card-title text-dark">Kualitas Premium</h5>
                    <p class="card-text text-muted">Bahan bakar dengan standar tertinggi untuk performa optimal kendaraan Anda.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 text-center mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="text-pertamina-blue mb-3">
                        <i class="fas fa-shield-alt fa-2x"></i>
                    </div>
                    <h5 class="card-title text-dark">Terpercaya</h5>
                    <p class="card-text text-muted">Perusahaan energi nasional yang telah dipercaya selama puluhan tahun.</p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4 text-center mb-3">
            <div class="card border-0 shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="text-warning mb-3">
                        <i class="fas fa-map-marker-alt fa-2x"></i>
                    </div>
                    <h5 class="card-title text-dark">Jaringan Luas</h5>
                    <p class="card-text text-muted">SPBU tersebar di seluruh Indonesia untuk kemudahan akses Anda.</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Info Section -->
    <div class="row mt-4 bg-light rounded p-4">
        <div class="col-12 text-center">
            <h3 class="text-dark h4 mb-3">KOMITMEN KAMI</h3>
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="text-success">
                        <i class="fas fa-leaf fa-2x mb-2"></i>
                        <h6 class="text-dark">Ramah Lingkungan</h6>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="text-info">
                        <i class="fas fa-hand-holding-usd fa-2x mb-2"></i>
                        <h6 class="text-dark">Harga Kompetitif</h6>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="text-pertamina-red">
                        <i class="fas fa-clock fa-2x mb-2"></i>
                        <h6 class="text-dark">Layanan 24/7</h6>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="text-pertamina-blue">
                        <i class="fas fa-users fa-2x mb-2"></i>
                        <h6 class="text-dark">Pelayanan Terbaik</h6>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .min-vh-80 {
        min-height: 80vh;
    }
    
    .card {
        transition: transform 0.3s ease;
    }
    
    .card:hover {
        transform: translateY(-5px);
    }
</style>
@endsection