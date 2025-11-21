@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="container">
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card bg-danger text-white">
                <div class="card-body">
                    <h5 class="card-title">Admin Dashboard</h5>
                    <p class="card-text">Selamat datang, {{ auth('admin')->user()->name }}!</p>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-body text-center">
                    <h1>📦</h1>
                    <h5 class="card-title">Kelola Produk</h5>
                    <p class="card-text">Lihat dan kelola semua produk dari semua penjual</p>
                    <a href="{{ route('admin.products') }}" class="btn btn-primary">Lihat Produk</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
