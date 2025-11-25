<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class SoftwareSeeder extends Seeder
{
    public function run(): void
    {
        $packages = [
            [
                'name' => 'Starter',
                'category' => 'software',
                'price' => 'Rp 100.000 / bulan',
                'description' => 'Untuk kios / usaha mikro',
                'features' => [
                    'Lokasi: 1',
                    'Pengguna: 1',
                    'Produk: 100',
                    'Faktur: 1.000',
                    'Trial: 1 hari'
                ],
                'is_featured' => false,
                'order' => 1
            ],
            [
                'name' => 'Retail',
                'category' => 'software',
                'price' => 'Rp 300.000 / bulan',
                'description' => 'Untuk toko menengah & multi-kasir',
                'features' => [
                    'Lokasi: 6',
                    'Pengguna: 12',
                    'Produk: 1.000',
                    'Faktur: 10.000',
                    'Trial: 3 hari'
                ],
                'is_featured' => true, // Populer
                'order' => 2
            ],
            [
                'name' => 'Pro Retail',
                'category' => 'software',
                'price' => 'Rp 600.000 / bulan',
                'description' => 'Untuk ritel berkembang',
                'features' => [
                    'Lokasi: 12',
                    'Pengguna: 24',
                    'Produk: 10.000',
                    'Faktur: 100.000',
                    'Trial: 7 hari'
                ],
                'is_featured' => false,
                'order' => 3
            ],
            [
                'name' => 'Enterprise',
                'category' => 'software',
                'price' => 'Rp 2.000.000 / bulan',
                'description' => 'Untuk franchise & enterprise besar',
                'features' => [
                    'Lokasi: 50',
                    'Pengguna: 60',
                    'Produk: 100.000',
                    'Faktur: 500.000',
                    'Trial: 14 hari'
                ],
                'is_featured' => false,
                'order' => 4
            ]
        ];

        foreach ($packages as $package) {
            Product::updateOrCreate(
                ['name' => $package['name'], 'category' => 'software'],
                $package
            );
        }
    }
}
