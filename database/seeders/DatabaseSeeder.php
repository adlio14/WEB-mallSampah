<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Product;
use App\Models\Voucher;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin User
        User::create([
            'name' => 'Admin MallSampah',
            'email' => 'admin@mallsampah.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Regular User
        User::create([
            'name' => 'Regular User',
            'email' => 'user@mallsampah.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'point_balance' => 0,
        ]);

        // Vouchers
        Voucher::create([
            'name' => 'Diskon Rp 10.000',
            'description' => 'Potongan harga Rp 10.000 untuk semua produk.',
            'points_required' => 1000,
            'discount_amount' => 10000,
        ]);

        Voucher::create([
            'name' => 'Diskon Rp 25.000',
            'description' => 'Potongan harga Rp 25.000 untuk semua produk.',
            'points_required' => 2000,
            'discount_amount' => 25000,
        ]);

        Voucher::create([
            'name' => 'Diskon Rp 50.000',
            'description' => 'Potongan harga Rp 50.000 untuk produk pilihan.',
            'points_required' => 4000,
            'discount_amount' => 50000,
        ]);

        // Products
        Product::create([
            'name' => 'Tumbler Bambu Ramah Lingkungan',
            'description' => 'Tumbler berbahan bambu asli yang elegan dan eco-friendly.',
            'price' => 75000,
            'image_url' => 'https://images.unsplash.com/photo-1602143407151-7111542de6e8?auto=format&fit=crop&q=80&w=400',
        ]);

        Product::create([
            'name' => 'Tas Belanja Kanvas',
            'description' => 'Tas belanja kuat dan tahan lama untuk mengurangi penggunaan plastik.',
            'price' => 35000,
            'image_url' => 'https://images.unsplash.com/photo-1597484661643-2f5fef640dd1?auto=format&fit=crop&q=80&w=400',
        ]);

        Product::create([
            'name' => 'Sedotan Stainless Steel (Set)',
            'description' => 'Set sedotan stainless beserta sikat pembersih.',
            'price' => 25000,
            'image_url' => 'https://images.unsplash.com/photo-1585002070183-5c7dd884489a?auto=format&fit=crop&q=80&w=400',
        ]);
    }
}
