# 🚀 Panduan Lengkap Setup Project Modul Auth Laravel

Panduan lengkap membuat project **Modul Auth** dari awal sampai selesai. Diasumsikan PHP, Composer, Node.js, dan Git sudah terinstall.

---

## 📑 Daftar Isi

1. [Membuat Project Laravel Baru](#1-membuat-project-laravel-baru)
2. [Struktur Database & Models](#2-struktur-database--models)
3. [Setup Autentikasi Multi-Role](#3-setup-autentikasi-multi-role)
4. [Konfigurasi Guards & Providers](#4-konfigurasi-guards--providers)
5. [Setup Frontend dengan Tailwind & Vite](#5-setup-frontend-dengan-tailwind--vite)
6. [Membuat Controllers & Routes](#6-membuat-controllers--routes)
7. [Membuat Views/Templates](#7-membuat-viewstemplates)
8. [Database Migrations](#8-database-migrations)
9. [Menjalankan Project](#9-menjalankan-project)
10. [Testing Autentikasi](#10-testing-autentikasi)
11. [Troubleshooting](#11-troubleshooting)

---

## 1. Membuat Project Laravel Baru

### **Step 1: Buat Project dengan Composer**

Buka terminal dan jalankan:

```bash
composer create-project laravel/laravel modul-auth
cd modul-auth
```

**Output yang diharapkan:**
```
Creating a "laravel/laravel" project at "./modul-auth"
Installing dependencies...
✓ Installation completed successfully
```

Project Laravel baru sudah jadi! Struktur folder akan tercipta otomatis.

---

## 2. Struktur Database & Models

### **Membuat Database Tables**

Dalam project Laravel, kita definisikan table struktur melalui **Migrations**.

### **2.1 Table yang Diperlukan**

Project ini memerlukan 5 table utama:

| No | Table | Model | Deskripsi |
|----|-------|-------|-----------|
| 1 | `users` | `User.php` | User biasa/regular users |
| 2 | `admins` | `Admin.php` | Administrator sistem |
| 3 | `sellers` | `Seller.php` | Penjual/merchant |
| 4 | `buyers` | `Buyer.php` | Pembeli |
| 5 | `products` | `Product.php` | Produk (relasi ke seller) |

---

### **2.2 Generate Models dengan Migration**

Laravel sudah menyediakan model `User` default. Kita perlu membuat model tambahan untuk Admin, Seller, Buyer, dan Product.

#### **Create Model Admin dengan Migration:**

```bash
php artisan make:model Admin -m
```

**Output:**
```
Model created successfully.
Migration created successfully.
```

Ini akan membuat 2 file:
- `app/Models/Admin.php` - Model file
- `database/migrations/XXXX_create_admins_table.php` - Migration file

#### **Create Model Seller:**

```bash
php artisan make:model Seller -m
```

#### **Create Model Buyer:**

```bash
php artisan make:model Buyer -m
```

#### **Create Model Product:**

```bash
php artisan make:model Product -m
```

---

### **2.3 Mendefinisikan Migration Files**

Sekarang kita perlu mengedit migration files untuk mendefinisikan struktur table.

#### **Buka file migration untuk Users (sudah ada):**

`database/migrations/0001_01_01_000000_create_users_table.php`

Pastikan isinya seperti ini:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
```

---

#### **Buka migration untuk Admins:**

`database/migrations/YYYY_MM_DD_XXXXXX_create_admins_table.php`

Edit isinya:

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('admins', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('admin'); // admin, super-admin, etc
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('admins');
    }
};
```

---

#### **Buka migration untuk Sellers:**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('sellers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('shop_name')->nullable();
            $table->text('description')->nullable();
            $table->string('phone')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('sellers');
    }
};
```

---

#### **Buka migration untuk Buyers:**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('buyers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('buyers');
    }
};
```

---

#### **Buka migration untuk Products:**

```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('seller_id')->constrained('sellers')->onDelete('cascade');
            $table->string('name');
            $table->text('description')->nullable();
            $table->decimal('price', 10, 2);
            $table->integer('stock')->default(0);
            $table->string('image')->nullable();
            $table->string('slug')->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
```

---

### **2.4 Mendefinisikan Models**

Setelah migration dibuat, update model files.

#### **Model User (update existing file):**

`app/Models/User.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
```

---

#### **Model Admin:**

`app/Models/Admin.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
```

---

#### **Model Seller:**

`app/Models/Seller.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Seller extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'shop_name',
        'description',
        'phone',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    // Relasi ke products
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
```

---

#### **Model Buyer:**

`app/Models/Buyer.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Buyer extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone',
        'address',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
```

---

#### **Model Product:**

`app/Models/Product.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'seller_id',
        'name',
        'description',
        'price',
        'stock',
        'image',
        'slug',
    ];

    // Relasi ke Seller
    public function seller()
    {
        return $this->belongsTo(Seller::class);
    }
}
```

---

## 3. Setup Autentikasi Multi-Role

### **3.1 Konsep Guard & Provider**

Dalam Laravel, sistem autentikasi menggunakan konsep **Guards** dan **Providers**:

- **Guard**: Mekanisme bagaimana session/token disimpan dan divalidasi
- **Provider**: Sumber data pengguna (tabel/model mana yang digunakan)

**Alur Autentikasi:**
```
User Login
    ↓
Check Guard (web/admin/seller/buyer)
    ↓
Query Provider (users/admins/sellers/buyers)
    ↓
Validate Credentials
    ↓
Create Session
    ↓
Redirect to Dashboard
```

---

### **3.2 Konfigurasi Guards & Providers**

Edit file `config/auth.php`

#### **A. Update 'guards' section:**

```php
'guards' => [
    'web' => [
        'driver' => 'session',
        'provider' => 'users',
    ],

    'admin' => [
        'driver' => 'session',
        'provider' => 'admins',
    ],

    'seller' => [
        'driver' => 'session',
        'provider' => 'sellers',
    ],

    'buyer' => [
        'driver' => 'session',
        'provider' => 'buyers',
    ],
],
```

#### **B. Update 'providers' section:**

```php
'providers' => [
    'users' => [
        'driver' => 'eloquent',
        'model' => App\Models\User::class,
    ],

    'admins' => [
        'driver' => 'eloquent',
        'model' => App\Models\Admin::class,
    ],

    'sellers' => [
        'driver' => 'eloquent',
        'model' => App\Models\Seller::class,
    ],

    'buyers' => [
        'driver' => 'eloquent',
        'model' => App\Models\Buyer::class,
    ],
],
```

---

### **3.3 Setup .env File**

Edit file `.env` di root project:

```dotenv
APP_NAME="Modul Auth"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

# Database - SQLite (default)
DB_CONNECTION=sqlite
# DB_DATABASE=${DB_DATABASE:-database/database.sqlite}

# Database - MySQL (uncomment jika ingin gunakan MySQL)
# DB_CONNECTION=mysql
# DB_HOST=127.0.0.1
# DB_PORT=3306
# DB_DATABASE=modul_auth
# DB_USERNAME=root
# DB_PASSWORD=

LOG_CHANNEL=stack
LOG_LEVEL=debug

SESSION_DRIVER=database
SESSION_LIFETIME=120

CACHE_STORE=database
QUEUE_CONNECTION=database
```

---

## 4. Konfigurasi Guards & Providers

### **4.1 Create Middleware untuk Each Guard**

Middleware digunakan untuk protect routes agar hanya user tertentu yang bisa akses.

#### **Create Admin Middleware:**

```bash
php artisan make:middleware AdminMiddleware
```

Edit `app/Http/Middleware/AdminMiddleware.php`:

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth('admin')->check()) {
            return $next($request);
        }

        return redirect('/admin/login');
    }
}
```

---

#### **Create Seller Middleware:**

```bash
php artisan make:middleware SellerMiddleware
```

Edit `app/Http/Middleware/SellerMiddleware.php`:

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class SellerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth('seller')->check()) {
            return $next($request);
        }

        return redirect('/seller/login');
    }
}
```

---

#### **Create Buyer Middleware:**

```bash
php artisan make:middleware BuyerMiddleware
```

Edit `app/Http/Middleware/BuyerMiddleware.php`:

```php
<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class BuyerMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if (auth('buyer')->check()) {
            return $next($request);
        }

        return redirect('/buyer/login');
    }
}
```

---

### **4.2 Register Middleware**

Edit `bootstrap/app.php`:

```php
use App\Http\Middleware\AdminMiddleware;
use App\Http\Middleware\SellerMiddleware;
use App\Http\Middleware\BuyerMiddleware;

return Application::configure(basePath: dirname(__DIR__))
    // ... existing code ...
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'admin' => AdminMiddleware::class,
            'seller' => SellerMiddleware::class,
            'buyer' => BuyerMiddleware::class,
        ]);
    })
    // ... rest of config ...
```

---

## 5. Setup Frontend dengan Tailwind & Vite

### **5.1 Install Dependencies**

```bash
npm install
```

---

### **5.2 Tailwind CSS Configuration**

Edit `tailwind.config.js`:

```javascript
/** @type {import('tailwindcss').Config} */
export default {
  content: [
    "./resources/**/*.blade.php",
    "./resources/**/*.js",
    "./resources/**/*.vue",
  ],
  theme: {
    extend: {},
  },
  plugins: [],
}
```

---

### **5.3 Update CSS**

Edit `resources/css/app.css`:

```css
@import "tailwindcss";

* {
  margin: 0;
  padding: 0;
  box-sizing: border-box;
}

body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}
```

---

### **5.4 Build Assets**

```bash
npm run build
```

Atau untuk development dengan watch mode:

```bash
npm run dev
```

---

## 6. Membuat Controllers & Routes

### **6.1 Create AuthController**

```bash
php artisan make:controller AuthController
```

Edit `app/Http/Controllers/AuthController.php`:

```php
<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Admin;
use App\Models\Seller;
use App\Models\Buyer;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ========== ADMIN ==========

    public function showAdminLoginForm()
    {
        return view('auth.admin_login');
    }

    public function loginAdmin(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (auth('admin')->attempt($credentials)) {
            return redirect('/admin/dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function adminDashboard()
    {
        return view('admin.dashboard');
    }

    public function logoutAdmin()
    {
        auth('admin')->logout();
        return redirect('/admin/login');
    }

    // ========== SELLER ==========

    public function showSellerLoginForm()
    {
        return view('auth.seller_login');
    }

    public function loginSeller(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (auth('seller')->attempt($credentials)) {
            return redirect('/seller/dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function sellerDashboard()
    {
        return view('seller.dashboard');
    }

    public function logoutSeller()
    {
        auth('seller')->logout();
        return redirect('/seller/login');
    }

    // ========== BUYER ==========

    public function showBuyerLoginForm()
    {
        return view('auth.buyer_login');
    }

    public function loginBuyer(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (auth('buyer')->attempt($credentials)) {
            return redirect('/buyer/dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
    }

    public function buyerDashboard()
    {
        return view('buyer.dashboard');
    }

    public function logoutBuyer()
    {
        auth('buyer')->logout();
        return redirect('/buyer/login');
    }
}
```

---

### **6.2 Create ProductController**

```bash
php artisan make:controller ProductController
```

Edit `app/Http/Controllers/ProductController.php`:

```php
<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Admin views all products
    public function adminProductList()
    {
        $products = Product::all();
        return view('admin.products.index', compact('products'));
    }

    // Seller views their own products
    public function sellerProductList()
    {
        $seller = auth('seller')->user();
        $products = $seller->products;
        return view('seller.products.index', compact('products'));
    }

    // Store new product
    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string',
            'description' => 'nullable|string',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
        ]);

        $seller = auth('seller')->user();
        $validated['seller_id'] = $seller->id;
        $validated['slug'] = str()->slug($validated['name']);

        Product::create($validated);

        return redirect('/seller/products')->with('success', 'Product created');
    }
}
```

---

### **6.3 Setup Routes**

Edit `routes/web.php`:

```php
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

// ========== ADMIN ROUTES ==========
Route::prefix('admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showAdminLoginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'loginAdmin'])->name('admin.login.post');

    Route::middleware('admin')->group(function () {
        Route::get('/dashboard', [AuthController::class, 'adminDashboard'])->name('admin.dashboard');
        Route::post('/logout', [AuthController::class, 'logoutAdmin'])->name('admin.logout');
        
        Route::get('/products', [ProductController::class, 'adminProductList'])->name('admin.products');
    });
});

// ========== SELLER ROUTES ==========
Route::prefix('seller')->group(function () {
    Route::get('/login', [AuthController::class, 'showSellerLoginForm'])->name('seller.login');
    Route::post('/login', [AuthController::class, 'loginSeller'])->name('seller.login.post');

    Route::middleware('seller')->group(function () {
        Route::get('/dashboard', [AuthController::class, 'sellerDashboard'])->name('seller.dashboard');
        Route::post('/logout', [AuthController::class, 'logoutSeller'])->name('seller.logout');
        
        Route::get('/products', [ProductController::class, 'sellerProductList'])->name('seller.products');
        Route::post('/products', [ProductController::class, 'storeProduct'])->name('seller.products.store');
    });
});

// ========== BUYER ROUTES ==========
Route::prefix('buyer')->group(function () {
    Route::get('/login', [AuthController::class, 'showBuyerLoginForm'])->name('buyer.login');
    Route::post('/login', [AuthController::class, 'loginBuyer'])->name('buyer.login.post');

    Route::middleware('buyer')->group(function () {
        Route::get('/dashboard', [AuthController::class, 'buyerDashboard'])->name('buyer.dashboard');
        Route::post('/logout', [AuthController::class, 'logoutBuyer'])->name('buyer.logout');
    });
});
```

---

## 7. Membuat Views/Templates

### **7.1 Create Layout Template**

Create file `resources/views/layouts/app.blade.php`:

```blade
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Modul Auth')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-50">
    <nav class="bg-white shadow">
        <div class="container mx-auto px-4 py-4">
            <div class="flex justify-between items-center">
                <h1 class="text-2xl font-bold">Modul Auth</h1>
                <div>
                    @auth('admin')
                        <span>Admin: {{ auth('admin')->user()->name }}</span>
                        <form action="{{ route('admin.logout') }}" method="POST" class="inline">
                            @csrf
                            <button class="ml-4 px-4 py-2 bg-red-500 text-white rounded">Logout</button>
                        </form>
                    @endauth

                    @auth('seller')
                        <span>Seller: {{ auth('seller')->user()->name }}</span>
                        <form action="{{ route('seller.logout') }}" method="POST" class="inline">
                            @csrf
                            <button class="ml-4 px-4 py-2 bg-red-500 text-white rounded">Logout</button>
                        </form>
                    @endauth

                    @auth('buyer')
                        <span>Buyer: {{ auth('buyer')->user()->name }}</span>
                        <form action="{{ route('buyer.logout') }}" method="POST" class="inline">
                            @csrf
                            <button class="ml-4 px-4 py-2 bg-red-500 text-white rounded">Logout</button>
                        </form>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <div class="container mx-auto px-4 py-8">
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
```

---

### **7.2 Create Login Views**

Create `resources/views/auth/admin_login.blade.php`:

```blade
@extends('layouts.app')

@section('title', 'Admin Login')

@section('content')
<div class="max-w-md mx-auto bg-white p-8 rounded-lg shadow">
    <h2 class="text-2xl font-bold mb-6">Admin Login</h2>

    <form action="{{ route('admin.login.post') }}" method="POST">
        @csrf

        <div class="mb-4">
            <label class="block text-gray-700 font-bold mb-2">Email</label>
            <input type="email" name="email" class="w-full px-4 py-2 border rounded" required>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 font-bold mb-2">Password</label>
            <input type="password" name="password" class="w-full px-4 py-2 border rounded" required>
        </div>

        <button type="submit" class="w-full bg-blue-500 text-white py-2 rounded font-bold">
            Login
        </button>
    </form>
</div>
@endsection
```

Create `resources/views/auth/seller_login.blade.php` (similar structure).

Create `resources/views/auth/buyer_login.blade.php` (similar structure).

---

### **7.3 Create Dashboard Views**

Create `resources/views/admin/dashboard.blade.php`:

```blade
@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="bg-white p-8 rounded-lg shadow">
    <h2 class="text-3xl font-bold mb-4">Admin Dashboard</h2>
    <p class="text-gray-600">Welcome, {{ auth('admin')->user()->name }}!</p>

    <div class="mt-6">
        <a href="{{ route('admin.products') }}" class="inline-block px-4 py-2 bg-blue-500 text-white rounded">
            View Products
        </a>
    </div>
</div>
@endsection
```

Create `resources/views/seller/dashboard.blade.php` (similar).

Create `resources/views/buyer/dashboard.blade.php` (similar).

---

## 8. Database Migrations

### **8.1 Run Migrations**

Setelah semua migration files dan models sudah dibuat, jalankan:

```bash
php artisan migrate
```

**Output yang diharapkan:**
```
Migrating: 0001_01_01_000000_create_users_table
Migrated:  0001_01_01_000000_create_users_table
Migrating: 0001_01_01_000001_create_cache_table
Migrated:  0001_01_01_000001_create_cache_table
Migrating: 0001_01_01_000002_create_jobs_table
Migrated:  0001_01_01_000002_create_jobs_table
Migrating: 2025_XX_XX_XXXXXX_create_admins_table
Migrated:  2025_XX_XX_XXXXXX_create_admins_table
Migrating: 2025_XX_XX_XXXXXX_create_sellers_table
Migrated:  2025_XX_XX_XXXXXX_create_sellers_table
Migrating: 2025_XX_XX_XXXXXX_create_buyers_table
Migrated:  2025_XX_XX_XXXXXX_create_buyers_table
Migrating: 2025_XX_XX_XXXXXX_create_products_table
Migrated:  2025_XX_XX_XXXXXX_create_products_table

Migration table created successfully.
```

---

### **8.2 Seed Test Data (Optional)**

Create `database/seeders/DatabaseSeeder.php`:

```php
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Admin;
use App\Models\Seller;
use App\Models\Buyer;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create test admin
        Admin::create([
            'name' => 'Admin User',
            'email' => 'admin@test.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create test seller
        $seller = Seller::create([
            'name' => 'Test Seller',
            'email' => 'seller@test.com',
            'password' => Hash::make('password'),
            'shop_name' => 'Test Shop',
            'description' => 'A test shop',
        ]);

        // Create test buyer
        Buyer::create([
            'name' => 'Test Buyer',
            'email' => 'buyer@test.com',
            'password' => Hash::make('password'),
            'phone' => '08123456789',
            'address' => 'Jl. Test',
        ]);

        // Create test products
        Product::create([
            'seller_id' => $seller->id,
            'name' => 'Test Product 1',
            'description' => 'A test product',
            'price' => 50000,
            'stock' => 10,
            'slug' => 'test-product-1',
        ]);
    }
}
```

Jalankan seeder:

```bash
php artisan db:seed
```

---

## 9. Menjalankan Project

### **9.1 Start Development Server**

```bash
php artisan serve
```

**Output:**
```
INFO  Server running on [http://127.0.0.1:8000].

Press Ctrl+C to quit.
```

Buka browser dan akses: `http://localhost:8000`

---

### **9.2 Start dengan Asset Watch Mode**

Di terminal yang berbeda:

```bash
npm run dev
```

Ini akan watch CSS/JS changes dan auto-compile.

---

### **9.3 Start Everything di Single Command**

Jika menggunakan Composer script (sudah dikonfigurasi):

```bash
composer run dev
```

---

## 10. Testing Autentikasi

### **10.1 Test Admin Login**

1. Akses: `http://localhost:8000/admin/login`
2. Email: `admin@test.com`
3. Password: `password`
4. Klik Login

Seharusnya redirect ke `/admin/dashboard`

---

### **10.2 Test Seller Login**

1. Akses: `http://localhost:8000/seller/login`
2. Email: `seller@test.com`
3. Password: `password`
4. Klik Login

Seharusnya redirect ke `/seller/dashboard`

---

### **10.3 Test Buyer Login**

1. Akses: `http://localhost:8000/buyer/login`
2. Email: `buyer@test.com`
3. Password: `password`
4. Klik Login

Seharusnya redirect ke `/buyer/dashboard`

---

### **10.4 Test Protected Routes**

Cobalah akses `/admin/dashboard` tanpa login, seharusnya redirect ke `/admin/login`

---

## 11. Troubleshooting

### **Problem: "No application key has been generated"**

**Solution:**
```bash
php artisan key:generate
```

---

### **Problem: "Class not found" error**

**Solution:**
```bash
composer dump-autoload
php artisan cache:clear
```

---

### **Problem: Database error / "file not found"**

**Solution (SQLite):**
```bash
# Create database file manually
touch database/database.sqlite

# Run migrations
php artisan migrate
```

---

### **Problem: "Permission denied" untuk storage**

**Solution (Linux/Mac):**
```bash
chmod -R 775 storage/
chmod -R 775 bootstrap/cache/
```

---

### **Problem: Port 8000 sudah digunakan**

**Solution:**
```bash
php artisan serve --port=8001
```

---

### **Problem: Assets (CSS/JS) tidak loading**

**Solution:**
```bash
npm run build
php artisan storage:link
```

---

### **Problem: Migration error "table already exists"**

**Solution:**
```bash
# Reset semua migrations dan jalankan ulang
php artisan migrate:refresh --seed
```

---

## ✅ Checklist Selesai Setup

- ✅ PHP 8.2+ terinstall
- ✅ Composer terinstall
- ✅ Node.js terinstall
- ✅ Project Laravel dibuat
- ✅ Models & Migrations dibuat
- ✅ Database tables terbuat (migrate)
- ✅ Guards & Providers dikonfigurasi
- ✅ Middleware dibuat & registered
- ✅ Controllers dibuat
- ✅ Routes didefinisikan
- ✅ Views dibuat
- ✅ Test data di-seed (optional)
- ✅ Assets di-build (npm run build)
- ✅ Server berjalan (php artisan serve)
- ✅ Bisa login dengan setiap role

---

## 📚 File-file Penting

| File | Deskripsi |
|------|-----------|
| `config/auth.php` | Konfigurasi Guards & Providers |
| `routes/web.php` | Definisi routes |
| `app/Http/Controllers/AuthController.php` | Logic autentikasi |
| `app/Models/*.php` | Model definitions |
| `database/migrations/*.php` | Database schema |
| `.env` | Environment variables |
| `resources/views/*.blade.php` | HTML templates |

---

## 🔗 Referensi Berguna

- Laravel Documentation: https://laravel.com/docs
- Laravel Authentication: https://laravel.com/docs/authentication
- Tailwind CSS: https://tailwindcss.com
- Vite: https://vitejs.dev

---

**Happy Coding! 🚀**
