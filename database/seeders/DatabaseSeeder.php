<?php

namespace Database\Seeders;

use App\Models\Admin;
use App\Models\Seller;
use App\Models\Buyer;
use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run(): void
    {
        $this->seedAdmin();
        $this->seedBuyers();
        $seller = $this->seedSellers();
        $this->seedProducts($seller);
    }

    /**
     * Seed 1 Admin
     */
    private function seedAdmin(): void
    {
        Admin::create([
            'name' => 'Admin Master',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
        ]);

    }

    /**
     * Seed 1 Seller
     * Mengembalikan objek Seller yang baru dibuat
     */
    private function seedSellers(): Seller
    {
        return Seller::create([
            'name' => 'Toko Elektronik',
            'email' => 'seller1@example.com',
            'password' => Hash::make('password123'),
            'shop_name' => 'Elektronik Premium Store',
            'description' => 'Toko elektronik terlengkap dengan harga kompetitif',
        ]);
    }

    /**
     * Seed 1 Buyer
     */
    private function seedBuyers(): void
    {
        Buyer::create([
            'name' => 'User Tester',
            'email' => 'buyer1@example.com',
            'password' => Hash::make('password123'),
            'phone' => '081234567890',
            'address' => 'Jl. Merdeka No. 10, Jakarta',
        ]);
    }

    /**
     * Seed produk untuk 1 Seller spesifik
     * @param \App\Models\Seller $seller
     */
    private function seedProducts(Seller $seller): void
    {
        $products = [
            [
                'name' => 'Laptop ASUS VivoBook 15',
                'description' => 'Laptop ringan dengan prosesor Intel Core i5, RAM 8GB, SSD 512GB. Cocok untuk pekerjaan dan gaming ringan.',
                'price' => 6500000,
                'stock' => 10,
                'image' => null,
            ],
            [
                'name' => 'Smartphone Samsung Galaxy A53',
                'description' => 'Smartphone flagship dengan layar AMOLED 120Hz, kamera 64MP, dan baterai 5000mAh.',
                'price' => 4500000,
                'stock' => 15,
                'image' => null,
            ],
            [
                'name' => 'Headphones Sony WH-CH720',
                'description' => 'Headphone nirkabel dengan suara berkualitas tinggi, daya tahan baterai hingga 35 jam.',
                'price' => 1200000,
                'stock' => 25,
                'image' => null,
            ],
            [
                'name' => 'Tablet iPad Pro 12.9"',
                'description' => 'Tablet premium dengan layar Liquid Retina XDR, chip M1, dan stylus Apple Pencil support.',
                'price' => 9500000,
                'stock' => 8,
                'image' => null,
            ],
            [
                'name' => 'Smartwatch Apple Watch Series 8',
                'description' => 'Jam tangan pintar dengan fitur kesehatan lengkap, GPS, dan water resistance hingga 50m.',
                'price' => 5200000,
                'stock' => 12,
                'image' => null,
            ],
        ];


        foreach ($products as $product) {
            $product['seller_id'] = $seller->id;
            Product::create($product);
        }
    }
}