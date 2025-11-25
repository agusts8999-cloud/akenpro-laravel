<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class FooterSeeder extends Seeder
{
    public function run(): void
    {
        $footerLinks = [
            [
                'title' => 'Layanan',
                'links' => [
                    ['label' => 'Software Kasir', 'url' => '/services', 'new_tab' => false],
                    ['label' => 'Aplikasi Custom', 'url' => '/services', 'new_tab' => false],
                    ['label' => 'Perangkat POS', 'url' => '/services', 'new_tab' => false],
                    ['label' => 'CCTV & Instalasi', 'url' => '/services', 'new_tab' => false],
                    ['label' => 'Jaringan & Server', 'url' => '/services', 'new_tab' => false],
                ]
            ],
            [
                'title' => 'Informasi',
                'links' => [
                    ['label' => 'Tentang Kami', 'url' => '/about', 'new_tab' => false],
                    ['label' => 'Blog', 'url' => 'https://akenpro.com/blog/', 'new_tab' => true],
                    ['label' => 'Syarat & Ketentuan', 'url' => 'https://akenpro.com/syarat-dan-ketentuan/', 'new_tab' => true],
                    ['label' => 'Kebijakan Retur', 'url' => 'https://akenpro.com/ketentuan-pembayaran-garansi-retur-pembatalan-proyek/', 'new_tab' => true],
                ]
            ],
            [
                'title' => 'Hubungi Kami',
                'links' => [
                    ['label' => 'WhatsApp', 'url' => 'https://wa.me/6281234567890', 'new_tab' => true],
                    ['label' => 'Konsultasi Gratis', 'url' => '/contact', 'new_tab' => false],
                    ['label' => 'Member Area', 'url' => 'https://akenpro.com/member/', 'new_tab' => true],
                    ['label' => 'Harga Jasa', 'url' => '/services', 'new_tab' => false],
                ]
            ]
        ];

        Setting::create([
            'key' => 'footer_configuration',
            'value' => 'Footer Links Configuration',
            'type' => 'json',
            'group' => 'general',
            'footer_links' => $footerLinks
        ]);
    }
}
