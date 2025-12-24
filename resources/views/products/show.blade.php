@extends('layouts.app')

@section('title', 'Detail Produk')

@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <a href="{{ route('products.index') }}" class="btn btn-outline-secondary mb-3">
                ← Kembali ke Daftar Produk
            </a>
        </div>
    </div>

    @if(isset($product))
    <div class="row">
        <!-- Product Image -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <img src="{{ $product['image_url'] ?? 'https://via.placeholder.com/500x400?text=No+Image' }}" 
                     class="card-img-top" 
                     alt="{{ $product['name'] }}"
                     style="height: 400px; object-fit: cover;"
                     onerror="this.src='https://via.placeholder.com/500x400?text=Image+Error'">
            </div>
        </div>

        <!-- Product Details -->
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <h1 class="card-title text-danger">{{ $product['name'] }}</h1>
                    
                    <div class="mb-3">
                        <span class="price-tag fs-2">Rp {{ number_format($product['price'], 0, ',', '.') }}</span>
                    </div>

                    <div class="mb-3">
                        <span class="badge bg-{{ $product['stock'] > 0 ? 'success' : 'danger' }} fs-6">
                            {{ $product['stock'] > 0 ? 'Tersedia' : 'Habis' }} - 
                            {{ number_format($product['stock'], 0, ',', '.') }} Liter
                        </span>
                    </div>

                    <div class="mb-4">
                        <h5>Deskripsi Produk:</h5>
                        <p class="card-text">{{ $product['description'] ?? 'Tidak ada deskripsi' }}</p>
                    </div>

                    <div class="product-info">
                        <h5>Informasi Produk:</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between">
                                <span>ID Produk:</span>
                                <strong>#{{ $product['id'] }}</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Kategori:</span>
                                <strong>Bahan Bakar</strong>
                            </li>
                            <li class="list-group-item d-flex justify-content-between">
                                <span>Status:</span>
                                <strong class="text-{{ $product['stock'] > 100 ? 'success' : ($product['stock'] > 0 ? 'warning' : 'danger') }}">
                                    {{ $product['stock'] > 100 ? 'Tersedia' : ($product['stock'] > 0 ? 'Menipis' : 'Habis') }}
                                </strong>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @else
    <div class="alert alert-danger text-center">
        <h4>Produk tidak ditemukan</h4>
        <p>Data produk tidak dapat diambil atau mungkin telah dihapus.</p>
    </div>
    @endif
</div>
@endsection