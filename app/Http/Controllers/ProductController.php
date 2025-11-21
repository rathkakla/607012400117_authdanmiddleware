<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{

    /**
     * Tampilkan semua produk untuk pembeli
     */
    public function buyerProductList()
    {
        $products = Product::with('seller')->paginate(12);
        return view('buyer.products', compact('products'));
    }

    /**
     * Tampilkan detail produk untuk pembeli
     */
    public function buyerProductDetail($id)
    {
        $product = Product::with('seller')->findOrFail($id);
        return view('buyer.product-detail', compact('product'));
    }

    /**
     * Tambahkan produk ke keranjang
     */
    public function addToCart(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        // Validasi stok
        if ($product->stock <= 0) {
            return back()->with('error', 'Produk tidak tersedia');
        }

        // Ambil cart dari session
        $cart = session()->get('cart', []);

        // Jika produk sudah ada di cart, tambah quantity
        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $request->input('quantity', 1);
        } else {
            // Tambah produk baru ke cart
            $cart[$id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => $request->input('quantity', 1),
                'image' => $product->image,
            ];
        }

        session()->put('cart', $cart);
        return back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    /**
     * Lihat keranjang belanja
     */
    public function viewCart()
    {
        return view('buyer.cart');
    }

    /**
     * Update jumlah item di keranjang
     */
    public function updateCart(Request $request, $id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            $quantity = $request->input('quantity', 1);
            if ($quantity <= 0) {
                unset($cart[$id]);
            } else {
                $cart[$id]['quantity'] = $quantity;
            }
            session()->put('cart', $cart);
        }

        return redirect()->route('buyer.cart')->with('success', 'Keranjang diperbarui!');
    }

    /**
     * Hapus item dari keranjang
     */
    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('buyer.cart')->with('success', 'Produk dihapus dari keranjang!');
    }

    /**
     * Kosongkan keranjang
     */
    public function clearCart()
    {
        session()->forget('cart');
        return redirect()->route('buyer.cart')->with('success', 'Keranjang dikosongkan!');
    }

    /**
     * List produk milik penjual (read)
     */
    public function sellerProductList()
    {
        $seller = Auth::guard('seller')->user();
        $products = Product::where('seller_id', $seller->id)->paginate(10);
        return view('seller.products', compact('products'));
    }

    /**
     * Tampil form create produk
     */
    public function sellerCreateProductForm()
    {
        return view('seller.create-product');
    }

    /**
     * Store produk baru (create)
     */
    public function sellerStoreProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
        ]);

        $seller = Auth::guard('seller')->user();
        $validated['seller_id'] = $seller->id;

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        Product::create($validated);

        return redirect()->route('seller.products')->with('success', 'Produk berhasil ditambahkan!');
    }

    /**
     * Tampil form edit produk
     */
    public function sellerEditProductForm($id)
    {
        $seller = Auth::guard('seller')->user();
        $product = Product::where('id', $id)->where('seller_id', $seller->id)->firstOrFail();
        return view('seller.edit-product', compact('product'));
    }

    /**
     * Update produk (edit)
     */
    public function sellerUpdateProduct(Request $request, $id)
    {
        $seller = Auth::guard('seller')->user();
        $product = Product::where('id', $id)->where('seller_id', $seller->id)->firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        $product->update($validated);

        return redirect()->route('seller.products')->with('success', 'Produk berhasil diperbarui!');
    }

    /**
     * List semua produk untuk admin
     */
    public function adminProductList()
    {
        $products = Product::with('seller')->paginate(15);
        return view('admin.products', compact('products'));
    }

    /**
     * Tampil detail produk untuk admin
     */
    public function adminProductDetail($id)
    {
        $product = Product::with('seller')->findOrFail($id);
        return view('admin.product-detail', compact('product'));
    }

    /**
     * Hapus produk (delete) - hanya admin
     */
    public function adminDeleteProduct($id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return redirect()->route('admin.products')->with('success', 'Produk berhasil dihapus!');
    }

    /**
     * Tampil form edit produk untuk admin
     */
    public function adminEditProductForm($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.edit-product', compact('product'));
    }

    /**
     * Update produk oleh admin (edit)
     */
    public function adminUpdateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imagePath = $image->store('products', 'public');
            $validated['image'] = $imagePath;
        }

        $product->update($validated);

        return redirect()->route('admin.products')->with('success', 'Produk berhasil diperbarui!');
    }
}
