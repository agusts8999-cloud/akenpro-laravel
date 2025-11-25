<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class AdditionalProductsSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            // CCTV Products (Need 3 more to fill the row)
            [
                'category' => 'cctv',
                'name' => 'Paket CCTV 8 Kamera',
                'image' => null,
                'price' => 'Rp 4.500.000',
                'specifications' => ['8x Kamera 2MP 1080p', 'DVR 8 Channel', 'HDD 1TB', 'Kabel 80 Meter', 'Instalasi Lengkap', 'Remote View', 'Garansi 1 Tahun'],
                'features' => ['Cakupan luas', 'Storage besar', 'Ideal untuk ruko'],
                'is_featured' => false,
                'is_active' => true,
                'order' => 4,
            ],
            [
                'category' => 'cctv',
                'name' => 'IP Camera Wireless',
                'image' => null,
                'price' => 'Rp 450.000',
                'specifications' => ['Resolusi 3MP', 'Rotasi 360 Derajat', 'Two-way Audio', 'Motion Detection', 'Night Vision', 'Support MicroSD 128GB', 'Aplikasi Mobile'],
                'features' => ['Tanpa kabel', 'Praktis', 'Smart detection'],
                'is_featured' => false,
                'is_active' => true,
                'order' => 5,
            ],
            [
                'category' => 'cctv',
                'name' => 'Paket CCTV High End',
                'image' => null,
                'price' => 'Rp 8.500.000',
                'specifications' => ['4x Kamera 5MP 4K', 'NVR 4 Channel POE', 'HDD 2TB Surveillance', 'Kabel LAN High Grade', 'Face Detection', 'Garansi 2 Tahun', 'Free Maintenance'],
                'features' => ['Kualitas 4K', 'Fitur AI', 'Profesional grade'],
                'is_featured' => true,
                'is_active' => true,
                'order' => 6,
            ],

            // POS Products (Already have 2, add 2 more)
            [
                'category' => 'pos',
                'name' => 'Scanner Barcode 2D',
                'image' => null,
                'price' => 'Rp 850.000',
                'specifications' => ['Scan 1D & 2D (QR)', 'Koneksi USB', 'Auto Sense', 'Stand Holder Included', 'Drop Test 1.5m', 'Garansi 1 Tahun'],
                'features' => ['Cepat & Akurat', 'Bisa QR Code', 'Tahan banting'],
                'is_featured' => false,
                'is_active' => true,
                'order' => 3,
            ],
            [
                'category' => 'pos',
                'name' => 'Laci Kasir (Cash Drawer)',
                'image' => null,
                'price' => 'Rp 450.000',
                'specifications' => ['Bahan Metal Kokoh', 'Koneksi RJ11 ke Printer', '5 Slot Uang Kertas', '4 Slot Koin', 'Kunci Pengaman', 'Dimensi 40x42cm'],
                'features' => ['Aman', 'Otomatis terbuka', 'Standard RJ11'],
                'is_featured' => false,
                'is_active' => true,
                'order' => 4,
            ],

            // Mini PC (Already have 1, add 3 more)
            [
                'category' => 'minipc',
                'name' => 'Mini PC Office Essential',
                'image' => null,
                'price' => 'Rp 2.800.000',
                'specifications' => ['Intel Celeron N5105', 'RAM 8GB', 'SSD 256GB', 'Windows 11', 'Dual HDMI', 'WiFi & Bluetooth', 'Garansi 1 Tahun'],
                'features' => ['Hemat listrik', 'Cukup untuk admin', 'Silent operation'],
                'is_featured' => false,
                'is_active' => true,
                'order' => 2,
            ],
            [
                'category' => 'minipc',
                'name' => 'Mini PC Gaming Entry',
                'image' => null,
                'price' => 'Rp 6.500.000',
                'specifications' => ['AMD Ryzen 5', 'Radeon Graphics', 'RAM 16GB Dual Channel', 'SSD 512GB NVMe', 'WiFi 6', 'Support 3 Monitor', 'Garansi 1 Tahun'],
                'features' => ['Bisa game ringan', 'Multitasking lancar', 'Compact gaming'],
                'is_featured' => false,
                'is_active' => true,
                'order' => 3,
            ],
            [
                'category' => 'minipc',
                'name' => 'Stick PC Portable',
                'image' => null,
                'price' => 'Rp 1.900.000',
                'specifications' => ['Intel Atom Quad Core', 'RAM 4GB', 'eMMC 64GB', 'Windows 10', 'HDMI Plug', 'USB 3.0', 'Pocket Size'],
                'features' => ['Sangat kecil', 'Langsung colok TV/Monitor', 'Portable'],
                'is_featured' => false,
                'is_active' => true,
                'order' => 4,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
