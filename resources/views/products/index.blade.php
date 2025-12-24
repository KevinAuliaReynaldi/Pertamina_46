@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')
<div class="container mt-4">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="text-center text-danger mb-3">PRODUK PERTAMINA</h1>
            <p class="text-center lead">Kualitas Terbaik untuk Performa Optimal Kendaraan Anda</p>
        </div>
    </div>

    <!-- Alert Messages -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Products Grid -->
    <div class="row">
        @if(isset($products) && count($products) > 0)
            @foreach($products as $product)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card product-card h-100">
                        <img src="{{ $product['image_url'] ?? 'https://via.placeholder.com/300x200?text=No+Image' }}" 
                             class="card-img-top product-image" 
                             alt="{{ $product['name'] }}"
                             onerror="this.src='https://via.placeholder.com/300x200?text=Image+Error'">
                        
                        <div class="card-body d-flex flex-column">
                            <h5 class="card-title text-danger">{{ $product['name'] }}</h5>
                            <p class="card-text flex-grow-1">
                                {{ Str::limit($product['description'] ?? 'Tidak ada deskripsi', 100) }}
                            </p>
                            
                            <div class="mt-auto">
                                <div class="d-flex justify-content-between align-items-center mb-2">
                                    <span class="price-tag">Rp {{ number_format($product['price'], 0, ',', '.') }}</span>
                                    <span class="badge bg-info text-dark">
                                        Stok: {{ number_format($product['stock'], 0, ',', '.') }} L
                                    </span>
                                </div>
                                
                                <a href="{{ route('products.show', $product['id']) }}" 
                                   class="btn btn-danger w-100">
                                    Lihat Detail
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="col-12">
                <div class="alert alert-warning text-center">
                    <h4>Tidak ada produk ditemukan</h4>
                    <p>Data produk tidak dapat diambil dari API atau belum tersedia.</p>
                </div>
            </div>
        @endif
    </div>
</div>
@endsection