@extends('layouts.app')

@section('title', 'Detail Produk - Admin')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card">
                <div class="card-header bg-danger text-white">
                    <h5 class="mb-0">📦 Detail Produk - Admin</h5>
                </div>
                <div class="card-body">
                    @if($product->image)
                        <div class="text-center mb-4">
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="img-fluid" style="max-height: 300px;">
                        </div>
                    @endif

                    <table class="table table-borderless">
                        <tr>
                            <th style="width: 150px;">Nama Produk</th>
                            <td>{{ $product->name }}</td>
                        </tr>
                        <tr>
                            <th>Penjual</th>
                            <td>{{ $product->seller->name }}</td>
                        </tr>
                        <tr>
                            <th>Toko</th>
                            <td>{{ $product->seller->shop_name ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Harga</th>
                            <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                        </tr>
                        <tr>
                            <th>Stok</th>
                            <td>{{ $product->stock }}</td>
                        </tr>
                        <tr>
                            <th>Deskripsi</th>
                            <td>{{ $product->description ?? '-' }}</td>
                        </tr>
                        <tr>
                            <th>Dibuat</th>
                            <td>{{ $product->created_at->format('d-m-Y H:i') }}</td>
                        </tr>
                        <tr>
                            <th>Diperbarui</th>
                            <td>{{ $product->updated_at->format('d-m-Y H:i') }}</td>
                        </tr>
                    </table>

                    <div class="mt-4">
                        <a href="{{ route('admin.product.edit', $product->id) }}" class="btn btn-warning">Edit Produk</a>
                        <form action="{{ route('admin.product.delete', $product->id) }}" method="POST" style="display: inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus?')">Hapus Produk</button>
                        </form>
                        <a href="{{ route('admin.products') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
