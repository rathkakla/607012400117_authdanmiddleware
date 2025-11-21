@extends('layouts.app')

@section('title', $product->name)

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-md-12">
            <a href="{{ route('buyer.products') }}" class="text-decoration-none">
                <i class="fas fa-arrow-left"></i> Kembali ke Katalog
            </a>
        </div>
    </div>

    <div class="row">

        <div class="col-md-6 mb-4">
            <div class="card border-0 shadow-sm overflow-hidden">
                @if($product->image)
                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid" style="height: 500px; object-fit: cover;">
                @else
                    <div class="d-flex align-items-center justify-content-center bg-light" style="height: 500px;">
                        <div class="text-center">
                            <i class="fas fa-image text-muted" style="font-size: 4rem;"></i>
                            <p class="text-muted mt-3">Tidak ada gambar tersedia</p>
                        </div>
                    </div>
                @endif
            </div>
        </div>

    
        <div class="col-md-6">
            
            <div class="mb-4">
                <h1 class="mb-2 fw-bold">{{ $product->name }}</h1>
                <p class="text-muted mb-3">
                    <i class="fas fa-store text-primary"></i> 
                    <strong>Penjual:</strong> {{ $product->seller->shop_name ?? $product->seller->name }}
                </p>
                <p class="text-muted small">
                    <i class="fas fa-envelope"></i> 
                    <strong>Email:</strong> {{ $product->seller->email }}
                </p>
            </div>

            
            <div class="mb-4 pb-4 border-bottom">
                <h2 class="text-danger fw-bold mb-0">Rp {{ number_format($product->price, 0, ',', '.') }}</h2>
            </div>

            
            <div class="mb-4">
                @if($product->stock > 0)
                    <span class="badge bg-success p-2" style="font-size: 0.9rem;">
                        <i class="fas fa-check-circle"></i> Stok Tersedia: {{ $product->stock }} unit
                    </span>
                @else
                    <span class="badge bg-danger p-2" style="font-size: 0.9rem;">
                        <i class="fas fa-times-circle"></i> Produk Habis
                    </span>
                @endif
            </div>

            
            <div class="mb-4">
                <h5 class="mb-3 fw-bold">📝 Deskripsi Produk</h5>
                <p class="text-secondary lead">{{ $product->description ?? 'Tidak ada deskripsi tersedia untuk produk ini.' }}</p>
            </div>

        
            <div class="mb-4">
                @auth('buyer')
                    <form action="{{ route('buyer.cart.add', $product->id) }}" method="POST" class="mb-3">
                        @csrf
                        <div class="input-group mb-3">
                            <label class="input-group-text fw-bold" for="quantity">
                                <i class="fas fa-boxes"></i> Jumlah
                            </label>
                            <input 
                                type="number" 
                                class="form-control" 
                                id="quantity" 
                                name="quantity" 
                                value="1" 
                                min="1" 
                                max="{{ $product->stock }}"
                                @if($product->stock <= 0) disabled @endif
                            >
                        </div>
                        <button 
                            type="submit" 
                            class="btn btn-success btn-lg w-100 fw-bold"
                            @if($product->stock <= 0) disabled @endif
                        >
                            <i class="fas fa-shopping-cart"></i> Tambah ke Keranjang
                        </button>
                    </form>
                @else
                    <div class="alert alert-warning border-0 shadow-sm" role="alert">
                        <i class="fas fa-lock"></i> 
                        Anda harus <a href="{{ route('buyer.login') }}" class="alert-link fw-bold">login sebagai pembeli</a> 
                        untuk menambahkan produk ke keranjang.
                    </div>
                @endauth

                <a href="{{ route('buyer.products') }}" class="btn btn-outline-secondary btn-lg w-100 fw-bold">
                    <i class="fas fa-arrow-left"></i> Kembali ke Katalog
                </a>
            </div>


        </div>
    </div>

    <hr class="my-5">
    <div class="row">
        <div class="col-md-12">
            <h4 class="mb-4 fw-bold">
                <i class="fas fa-thumbs-up"></i> Produk dari Penjual yang Sama
            </h4>
            <div class="row g-4">
                @forelse($product->seller->products()->where('id', '!=', $product->id)->limit(3)->get() as $related)
                    <div class="col-lg-4 col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            @if($related->image)
                                <img src="{{ asset('storage/' . $related->image) }}" class="card-img-top" alt="{{ $related->name }}" style="height: 200px; object-fit: cover;">
                            @else
                                <div class="bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <span class="text-muted">Tidak ada gambar</span>
                                </div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <h6 class="card-title fw-bold">{{ $related->name }}</h6>
                                <p class="card-text text-danger fw-bold mb-3">Rp {{ number_format($related->price, 0, ',', '.') }}</p>
                                <a href="{{ route('buyer.product.detail', $related->id) }}" class="btn btn-sm btn-outline-primary mt-auto">
                                    <i class="fas fa-eye"></i> Lihat
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-md-12">
                        <p class="text-muted text-center">Tidak ada produk lain dari penjual ini</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>

<style>
    .btn-lg {
        padding: 0.75rem 1.5rem;
        font-size: 1rem;
    }

    .btn-success:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(25, 135, 84, 0.4);
    }

    .btn-outline-secondary:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
    }

    .card:hover {
        transition: all 0.3s ease;
    }
</style>
@endsection
