@extends('layouts.app')

@section('title', 'Keranjang Belanja')

@section('content')
<div class="container py-4">
    <h2 class="mb-4">Keranjang Belanja</h2>
    
    @if(session('cart') && count(session('cart')) > 0)
        <div class="row">
            <div class="col-lg-8">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Produk</th>
                                <th>Harga</th>
                                <th>Jumlah</th>
                                <th>Total</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $grandTotal = 0;
                            @endphp
                            @foreach(session('cart') as $id => $item)
                                @php
                                    $itemTotal = $item['price'] * $item['quantity'];
                                    $grandTotal += $itemTotal;
                                @endphp
                                <tr>
                                    <td>{{ $item['name'] }}</td>
                                    <td>Rp {{ number_format($item['price'], 0, ',', '.') }}</td>
                                    <td>
                                        <form action="{{ route('buyer.cart.update', $id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <div class="input-group" style="width: 100px;">
                                                <input type="number" name="quantity" class="form-control form-control-sm" value="{{ $item['quantity'] }}" min="1">
                                                </button>
                                            </div>
                                        </form>
                                    </td>
                                    <td><strong>Rp {{ number_format($itemTotal, 0, ',', '.') }}</strong></td>
                                    <td>
                                        <form action="{{ route('buyer.cart.remove', $id) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    <a href="{{ route('buyer.products') }}" class="btn btn-secondary">Lanjut Belanja</a>
                    <form action="{{ route('buyer.cart.clear') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-warning" onclick="return confirm('Yakin ingin menghapus semua item?')">Kosongkan</button>
                    </form>
                </div>
            </div>

            <div class="col-lg-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Ringkasan</h5>
                        <hr>
                        <div class="d-flex justify-content-between mb-2">
                            <span>Subtotal:</span>
                            <strong>Rp {{ number_format($grandTotal, 0, ',', '.') }}</strong>
                        </div>
                        <div class="d-flex justify-content-between mb-3">
                            <span>Diskon:</span>
                            <span>Rp 0</span>
                        </div>
                        <hr>
                        <div class="d-flex justify-content-between mb-3">
                            <h5 class="mb-0">Total:</h5>
                            <h5 class="mb-0 text-danger">Rp {{ number_format($grandTotal, 0, ',', '.') }}</h5>
                        </div>
                        <button class="btn btn-success w-100">Checkout</button>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="alert alert-info text-center py-5">
            <h5>Keranjang Anda Kosong</h5>
            <p class="mb-3">Belum ada produk yang ditambahkan</p>
            <a href="{{ route('buyer.products') }}" class="btn btn-primary">Mulai Berbelanja</a>
        </div>
    @endif
</div>
@endsection
