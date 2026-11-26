<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Store;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OrderSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Pastikan ada akun Pembeli (Customers)
        $customers = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@email.com',
                'password' => Hash::make('password123'),
                'role' => 'customer',
            ],
            [
                'name' => 'Siti Aminah',
                'email' => 'siti.aminah@email.com',
                'password' => Hash::make('password123'),
                'role' => 'customer',
            ],
            [
                'name' => 'Rian Pratama',
                'email' => 'rian.pratama@email.com',
                'password' => Hash::make('password123'),
                'role' => 'customer',
            ],
            [
                'name' => 'Dewi Lestari',
                'email' => 'dewi.lestari@email.com',
                'password' => Hash::make('password123'),
                'role' => 'customer',
            ],
        ];

        $customerModels = [];
        foreach ($customers as $c) {
            $customerModels[] = User::firstOrCreate(
                ['email' => $c['email']],
                $c
            );
        }

        // 2. Ambil Toko dan Produk yang ada
        $store = Store::first();
        if (!$store) {
            return;
        }

        $products = Product::where('store_id', $store->id)->get();
        if ($products->isEmpty()) {
            return;
        }

        // 3. Buat beberapa sample orders dengan status berbeda
        $sampleOrders = [
            [
                'order_code' => 'ORD-9921',
                'user_id' => $customerModels[0]->id,
                'store_id' => $store->id,
                'total_amount' => 1499000,
                'shipping_address' => 'Jl. Kebon Jeruk No. 14, Jakarta Barat',
                'courier' => 'JNE Reguler',
                'tracking_number' => null,
                'status' => 'pending',
                'created_at' => now()->subHours(2),
            ],
            [
                'order_code' => 'ORD-9922',
                'user_id' => $customerModels[1]->id,
                'store_id' => $store->id,
                'total_amount' => 899000,
                'shipping_address' => 'Jl. Merdeka No. 45, Bandung',
                'courier' => 'SiCepat BEST',
                'tracking_number' => null,
                'status' => 'processing',
                'created_at' => now()->subHours(5),
            ],
            [
                'order_code' => 'ORD-9920',
                'user_id' => $customerModels[1]->id,
                'store_id' => $store->id,
                'total_amount' => 350000,
                'shipping_address' => 'Jl. Sudirman No. 102, Jakarta Selatan',
                'courier' => 'J&T Express',
                'tracking_number' => 'JP98213821',
                'status' => 'shipped',
                'created_at' => now()->subDays(1),
            ],
            [
                'order_code' => 'ORD-9919',
                'user_id' => $customerModels[2]->id,
                'store_id' => $store->id,
                'total_amount' => 850000,
                'shipping_address' => 'Jl. Dago No. 88, Bandung',
                'courier' => 'JNE YES',
                'tracking_number' => 'JNE-00129312',
                'status' => 'delivered',
                'created_at' => now()->subDays(2),
            ],
            [
                'order_code' => 'ORD-9918',
                'user_id' => $customerModels[3]->id,
                'store_id' => $store->id,
                'total_amount' => 2100000,
                'shipping_address' => 'Jl. Malioboro No. 12, Yogyakarta',
                'courier' => 'Pos Indonesia',
                'tracking_number' => 'POS-998231',
                'status' => 'delivered',
                'created_at' => now()->subDays(3),
            ],
            [
                'order_code' => 'ORD-9917',
                'user_id' => $customerModels[0]->id,
                'store_id' => $store->id,
                'total_amount' => 450000,
                'shipping_address' => 'Jl. Pemuda No. 7, Semarang',
                'courier' => 'J&T Express',
                'tracking_number' => 'JP11223344',
                'status' => 'shipped',
                'created_at' => now()->subDays(4),
            ],
            [
                'order_code' => 'ORD-9916',
                'user_id' => $customerModels[2]->id,
                'store_id' => $store->id,
                'total_amount' => 620000,
                'shipping_address' => 'Jl. Diponegoro No. 3, Surabaya',
                'courier' => 'SiCepat REG',
                'tracking_number' => null,
                'status' => 'pending',
                'created_at' => now()->subDays(5),
            ],
        ];

        foreach ($sampleOrders as $o) {
            Order::firstOrCreate(
                ['order_code' => $o['order_code']],
                $o
            );
        }
    }
}
