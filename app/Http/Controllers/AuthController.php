<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\Seller;
use App\Models\Buyer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    /**
     * ============================================
     * ADMIN AUTHENTICATION
     * ============================================
     */

    /**
     * Tampil form login admin
     */
    public function showAdminLoginForm()
    {
        return view('auth.admin-login');
    }

    /**
     * Login admin
     */
    public function loginAdmin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('admin')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('admin.dashboard')->with('success', 'Login sebagai admin berhasil!');
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    /**
     * Dashboard admin
     */
    public function adminDashboard()
    {
        return view('admin.dashboard');
    }

    /**
     * Logout admin
     */
    public function logoutAdmin(Request $request)
    {
        Auth::guard('admin')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('admin.login')->with('success', 'Logout berhasil!');
    }

    /**
     * ============================================
     * SELLER AUTHENTICATION
     * ============================================
     */

    /**
     * Tampil form login seller
     */
    public function showSellerLoginForm()
    {
        return view('auth.seller-login');
    }

    /**
     * Tampil form register seller
     */
    public function showSellerRegisterForm()
    {
        return view('auth.seller-register');
    }

    /**
     * Register seller baru
     */
    public function registerSeller(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:sellers',
            'password' => 'required|string|min:8|confirmed',
            'shop_name' => 'nullable|string|max:255',
        ]);

        $seller = Seller::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'shop_name' => $validated['shop_name'] ?? null,
        ]);

        Auth::guard('seller')->login($seller);
        return redirect()->route('seller.dashboard')->with('success', 'Registrasi sebagai penjual berhasil!');
    }

    /**
     * Login seller
     */
    public function loginSeller(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('seller')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('seller.dashboard')->with('success', 'Login sebagai penjual berhasil!');
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    /**
     * Dashboard seller
     */
    public function sellerDashboard()
    {
        return view('seller.dashboard');
    }

    /**
     * Logout seller
     */
    public function logoutSeller(Request $request)
    {
        Auth::guard('seller')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('seller.login')->with('success', 'Logout berhasil!');
    }

    /**
     * ============================================
     * BUYER AUTHENTICATION
     * ============================================
     */

    /**
     * Tampil form login buyer
     */
    public function showBuyerLoginForm()
    {
        return view('auth.buyer-login');
    }

    /**
     * Tampil form register buyer
     */
    public function showBuyerRegisterForm()
    {
        return view('auth.buyer-register');
    }

    /**
     * Register buyer baru
     */
    public function registerBuyer(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:buyers',
            'password' => 'required|string|min:8|confirmed',
            'phone' => 'nullable|string|max:15',
        ]);

        $buyer = Buyer::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone' => $validated['phone'] ?? null,
        ]);

        Auth::guard('buyer')->login($buyer);
        return redirect()->route('buyer.products')->with('success', 'Registrasi sebagai pembeli berhasil!');
    }

    /**
     * Login buyer
     */
    public function loginBuyer(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::guard('buyer')->attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->route('buyer.products')->with('success', 'Login sebagai pembeli berhasil!');
        }

        return back()->withErrors([
            'email' => 'Email atau password tidak sesuai.',
        ])->onlyInput('email');
    }

    /**
     * Logout buyer
     */
    public function logoutBuyer(Request $request)
    {
        Auth::guard('buyer')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('buyer.login')->with('success', 'Logout berhasil!');
    }
}
