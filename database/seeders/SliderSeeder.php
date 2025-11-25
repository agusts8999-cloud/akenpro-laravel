<?php

namespace Database\Seeders;

use App\Models\Slider;
use Illuminate\Database\Seeder;

class SliderSeeder extends Seeder
{
    public function run(): void
    {
        $sliders = [
            [
                'title' => 'Solusi Digital untuk Bisnis Anda',
                'subtitle' => '🚀 Tingkatkan Efisiensi dengan Teknologi',
                'description' => 'Software kasir, CCTV, jaringan, dan layanan IT profesional untuk mengembangkan bisnis Anda.',
                'image' => 'sliders/slider1.jpg',
                'button_text' => 'Lihat Produk',
                'button_url' => '/produk',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'title' => 'Software Kasir Terpercaya',
                'subtitle' => '💻 Kelola Bisnis Lebih Mudah',
                'description' => 'Sistem POS modern dengan fitur lengkap untuk retail, F&B, dan berbagai jenis bisnis.',
                'image' => 'sliders/slider2.jpg',
                'button_text' => 'Coba Sekarang',
                'button_url' => '/produk',
                'is_active' => true,
                'order' => 2,
            ],
            [
                'title' => 'Instalasi CCTV Profesional',
                'subtitle' => '🔒 Keamanan Terjamin 24/7',
                'description' => 'Sistem CCTV berkualitas tinggi dengan instalasi profesional dan garansi resmi.',
                'image' => 'sliders/slider3.jpg',
                'button_text' => 'Konsultasi Gratis',
                'button_url' => '/kontak',
                'is_active' => true,
                'order' => 3,
            ],
        ];

        foreach ($sliders as $slider) {
            Slider::updateOrCreate(
                ['title' => $slider['title']],
                $slider
            );
        }
    }
}
