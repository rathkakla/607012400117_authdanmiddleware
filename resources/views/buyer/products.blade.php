@extends('layouts.app')

@section('title', 'Katalog Produk - Pembeli')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Katalog Produk</h2>

    @if($products->count() > 0)
        <div class="row g-3">
            @foreach($products as $product)
                <div class="col-lg-4 col-md-6">
                    <div class="card h-100">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" class="card-img-top" alt="{{ $product->name }}" style="height: 200px; object-fit: cover;">
                        @else
                            <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                <span class="text-muted">Tidak ada gambar</span>
                            </div>
                        @endif
                        <div class="card-body">
                            <h5 class="card-title">{{ $product->name }}</h5>
                            <p class="card-text text-muted small">{{ $product->seller->shop_name ?? $product->seller->name }}</p>
                            <p class="card-text small">{{ Str::limit($product->description ?? 'Tidak ada deskripsi', 60, '...') }}</p>
                            <h5 class="text-danger mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</h5>
                            <p class="text-muted small mb-3">
                                @if($product->stock > 0)
                                    Stok: {{ $product->stock }}
                                @else
                                    <span class="text-danger">Habis</span>
                                @endif
                            </p>
                            <a href="{{ route('buyer.product.detail', $product->id) }}" class="btn btn-primary btn-sm w-100">
                                Lihat Detail
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="row mt-4">
            <div class="col-12 d-flex justify-content-center">
                {{ $products->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <h5>Tidak ada produk tersedia</h5>
            <p class="mb-0">Silakan cek kembali kemudian</p>
        </div>
    @endif
</div>
@endsection
