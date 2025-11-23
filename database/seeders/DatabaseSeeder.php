<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Service;
use App\Models\Product;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create admin user
        User::updateOrCreate(
            ['email' => 'admin@akenpro.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]
        );

        // Create services
        $services = [
            [
                'icon' => '💻',
                'title' => 'Servis Komputer & Laptop',
                'description' => 'Layanan perbaikan dan maintenance komputer/laptop profesional dengan diagnosa menyeluruh dan garansi pekerjaan.',
                'price_start' => 'Mulai dari Rp 50.000',
                'features' => ['Diagnosa dan troubleshooting', 'Pembersihan komponen', 'Upgrade RAM/SSD', 'Perbaikan hardware', 'Optimasi performa', 'Garansi 7-30 hari'],
                'is_active' => true,
                'order' => 1,
            ],
            [
                'icon' => '⚙️',
                'title' => 'Instalasi Operating System',
                'description' => 'Instalasi Windows, Linux, atau macOS dengan konfigurasi optimal dan driver lengkap.',
                'price_start' => 'Mulai dari Rp 75.000',
                'features' => ['Instalasi Windows 10/11, Linux, macOS', 'Partisi dan format hard disk', 'Instalasi driver lengkap', 'Konfigurasi sistem optimal', 'Aktivasi dan update sistem', 'Transfer data'],
                'is_active' => true,
                'order' => 2,
            ],
            [
                'icon' => '🌐',
                'title' => 'Instalasi Jaringan LAN/WiFi',
                'description' => 'Instalasi jaringan kabel dan wireless untuk kantor, toko, atau rumah dengan konfigurasi profesional.',
                'price_start' => 'Mulai dari Rp 500.000',
                'features' => ['Perencanaan topologi jaringan', 'Instalasi kabel UTP/fiber optic', 'Setup router, switch, access point', 'Konfigurasi IP dan DHCP', 'Keamanan jaringan', 'Testing dan optimasi'],
                'is_active' => true,
                'order' => 3,
            ],
            [
                'icon' => '📹',
                'title' => 'Instalasi CCTV Profesional',
                'description' => 'Paket lengkap CCTV dengan kamera HD/Full HD, DVR/NVR, dan instalasi profesional untuk keamanan maksimal.',
                'price_start' => 'Mulai dari Rp 2.500.000',
                'features' => ['Kamera CCTV HD 720p/1080p/2MP/4MP', 'DVR/NVR dengan storage HDD', 'Instalasi kabel dan mounting', 'Konfigurasi remote viewing', 'Garansi 1 tahun', 'Free maintenance 3 bulan'],
                'is_active' => true,
                'order' => 4,
            ],
        ];

        foreach ($services as $service) {
            Service::create($service);
        }

        // Create products
        $products = [
            [
                'category' => 'pos',
                'name' => 'Paket POS Basic',
                'image' => null,
                'price' => 'Rp 3.500.000',
                'specifications' => ['Mini PC Intel Celeron/Core i3', 'RAM 4GB DDR4', 'SSD 128GB', 'Monitor LED 15.6"', 'Software Kasir Gratis', 'Garansi 1 Tahun'],
                'features' => ['Komputer kasir lengkap', 'Software included', 'Siap pakai'],
                'is_featured' => true,
                'is_active' => true,
                'order' => 1,
            ],
            [
                'category' => 'pos',
                'name' => 'Paket POS + Printer',
                'image' => null,
                'price' => 'Rp 4.500.000',
                'specifications' => ['Mini PC Intel Core i3', 'RAM 8GB DDR4', 'SSD 256GB', 'Monitor LED 15.6"', 'Printer Thermal 58mm/80mm', 'Software Kasir Premium', 'Garansi 1 Tahun'],
                'features' => ['Komputer kasir + printer', 'Software premium', 'Siap operasional'],
                'is_featured' => true,
                'is_active' => true,
                'order' => 2,
            ],
            [
                'category' => 'cctv',
                'name' => 'Paket CCTV 4 Kamera',
                'image' => null,
                'price' => 'Rp 2.500.000',
                'specifications' => ['4x Kamera 2MP 1080p', 'DVR 4 Channel', 'HDD 500GB', 'Kabel 40 Meter', 'Instalasi Lengkap', 'Remote View (HP/PC)', 'Garansi 1 Tahun'],
                'features' => ['Paket lengkap CCTV', 'Instalasi included', 'Remote viewing'],
                'is_featured' => true,
                'is_active' => true,
                'order' => 3,
            ],
            [
                'category' => 'minipc',
                'name' => 'Mini PC Business',
                'image' => null,
                'price' => 'Rp 4.500.000',
                'specifications' => ['Intel Core i3/i5 Gen 10+', 'RAM 8GB DDR4', 'SSD 256GB NVMe', 'WiFi 6 & Bluetooth 5.0', 'Windows 11 Pro', 'Multi Display Support', 'Garansi 1 Tahun'],
                'features' => ['Performa tinggi', 'Hemat energi', 'Compact design'],
                'is_featured' => true,
                'is_active' => true,
                'order' => 4,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create pages
        Page::create([
            'slug' => 'tentang-kami',
            'title' => 'Tentang Kami',
            'meta_description' => 'Akenpro adalah penyedia solusi IT terpercaya di Jakarta dengan pengalaman lebih dari 10 tahun dalam industri teknologi informasi.',
            'meta_keywords' => 'tentang akenpro, perusahaan IT jakarta, solusi teknologi',
            'content' => '<h2>Tentang Akenpro</h2><p>Akenpro adalah penyedia solusi IT terpercaya yang telah melayani berbagai bisnis di Indonesia selama lebih dari 10 tahun...</p>',
            'is_active' => true,
        ]);

        // Create settings
        $settings = [
            ['key' => 'site_name', 'value' => 'Akenpro', 'type' => 'text', 'group' => 'general'],
            ['key' => 'site_logo', 'value' => '/images/logo.png', 'type' => 'image', 'group' => 'general'],
            ['key' => 'whatsapp_number', 'value' => '6281219752227', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'email', 'value' => 'info@akenpro.com', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'address', 'value' => 'Jl. Lingkungan III Rt.004 Rw.03 No.11, Kel. Tegal Alur, Kec. Kalideres, Jakarta Barat 11820', 'type' => 'text', 'group' => 'contact'],
            ['key' => 'office_hours', 'value' => 'Senin - Jumat: 09:00 - 17:00, Sabtu: 09:00 - 15:00', 'type' => 'text', 'group' => 'contact'],
        ];

        foreach ($settings as $setting) {
            Setting::create($setting);
        }
    }
}
