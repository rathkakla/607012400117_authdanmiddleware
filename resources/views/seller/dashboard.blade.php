@extends('layouts.app')

@section('title', 'Seller Dashboard')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Penjual Dashboard</h5>
                    <p class="card-text">Selamat datang, {{ auth('seller')->user()->name }}!</p>
                    @if(auth('seller')->user()->shop_name)
                        <p class="card-text"><strong>Toko:</strong> {{ auth('seller')->user()->shop_name }}</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <h1>📦</h1>
                    <h5 class="card-title">Produk Saya</h5>
                    <p class="card-text">Kelola produk yang telah Anda daftarkan</p>
                    <a href="{{ route('seller.products') }}" class="btn btn-info text-white">Lihat Produk</a>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title">Tambah Produk Baru</h5>
                    <p class="card-text">Tambahkan produk baru ke katalog toko Anda</p>
                    <a href="{{ route('seller.product.create') }}" class="btn btn-success">Tambah Produk</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
