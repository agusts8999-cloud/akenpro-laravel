<?php

namespace Database\Seeders;

use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class TestimonialSeeder extends Seeder
{
    public function run(): void
    {
        $testimonials = [
            [
                'customer_name' => 'Budi Santoso',
                'position' => 'Owner',
                'company' => 'Toko Elektronik Jaya',
                'photo' => null,
                'rating' => 5,
                'testimonial' => 'Pelayanan Akenpro sangat memuaskan! Sistem POS yang dipasang sangat membantu operasional toko kami. Tim teknisi juga sangat responsif dan profesional.',
                'is_featured' => true,
                'is_active' => true,
                'order' => 1,
            ],
            [
                'customer_name' => 'Siti Nurhaliza',
                'position' => 'Manager',
                'company' => 'PT Retail Indonesia',
                'photo' => null,
                'rating' => 5,
                'testimonial' => 'Sudah 2 tahun menggunakan software kasir dari Akenpro. Sangat membantu dalam mengelola stok dan laporan penjualan. Highly recommended!',
                'is_featured' => true,
                'is_active' => true,
                'order' => 2,
            ],
            [
                'customer_name' => 'Ahmad Fauzi',
                'position' => 'CEO',
                'company' => 'CV Maju Bersama',
                'photo' => null,
                'rating' => 5,
                'testimonial' => 'CCTV yang dipasang Akenpro sangat jernih dan bisa diakses dari HP. Instalasi cepat dan rapi. Harga juga kompetitif.',
                'is_featured' => true,
                'is_active' => true,
                'order' => 3,
            ],
            [
                'customer_name' => 'Dewi Lestari',
                'position' => 'Owner',
                'company' => 'Warung Makan Sederhana',
                'photo' => null,
                'rating' => 5,
                'testimonial' => 'Terima kasih Akenpro! Sekarang warung saya sudah pakai sistem kasir digital. Lebih praktis dan tidak ada uang kembalian yang hilang lagi.',
                'is_featured' => false,
                'is_active' => true,
                'order' => 4,
            ],
            [
                'customer_name' => 'Hendra Wijaya',
                'position' => 'Manager IT',
                'company' => 'Toko Bangunan Sejahtera',
                'photo' => null,
                'rating' => 4,
                'testimonial' => 'Pelayanan bagus, harga terjangkau. Mini PC yang dibeli untuk kasir sangat awet dan hemat listrik. Recommended untuk UMKM.',
                'is_featured' => false,
                'is_active' => true,
                'order' => 5,
            ],
            [
                'customer_name' => 'Rina Kusuma',
                'position' => 'Owner',
                'company' => 'Restoran Padang Minang',
                'photo' => null,
                'rating' => 5,
                'testimonial' => 'Instalasi jaringan WiFi untuk restoran sangat memuaskan. Sekarang customer bisa akses WiFi gratis dengan lancar. Terima kasih Akenpro!',
                'is_featured' => false,
                'is_active' => true,
                'order' => 6,
            ],
        ];

        foreach ($testimonials as $testimonial) {
            Testimonial::updateOrCreate(
                [
                    'customer_name' => $testimonial['customer_name'],
                    'company' => $testimonial['company']
                ],
                $testimonial
            );
        }
    }
}
