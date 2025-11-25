<?php

namespace Database\Seeders;

use App\Models\Download;
use App\Models\Product;
use Illuminate\Database\Seeder;

class DownloadSeeder extends Seeder
{
    public function run(): void
    {
        $downloads = [
            // Documentation
            [
                'title' => 'Panduan Instalasi POS System',
                'description' => 'Panduan lengkap instalasi dan konfigurasi sistem POS untuk toko retail.',
                'category' => 'documentation',
                'file_path' => 'downloads/panduan-pos.pdf',
                'file_name' => 'Panduan_Instalasi_POS_v1.0.pdf',
                'file_size' => 2048000, // 2MB
                'file_type' => 'application/pdf',
                'version' => '1.0',
                'release_date' => '2025-01-15',
                'product_id' => Product::where('category', 'pos')->first()?->id,
                'is_active' => true,
                'order' => 1,
            ],
            [
                'title' => 'Manual Pengguna Software Kasir',
                'description' => 'Buku manual lengkap penggunaan software kasir Akenpro untuk pemula hingga advanced.',
                'category' => 'documentation',
                'file_path' => 'downloads/manual-kasir.pdf',
                'file_name' => 'Manual_Software_Kasir_v2.5.pdf',
                'file_size' => 5120000, // 5MB
                'file_type' => 'application/pdf',
                'version' => '2.5',
                'release_date' => '2025-02-01',
                'product_id' => null,
                'is_active' => true,
                'order' => 2,
            ],
            [
                'title' => 'Tutorial Konfigurasi CCTV',
                'description' => 'Panduan step-by-step konfigurasi CCTV, remote viewing, dan troubleshooting.',
                'category' => 'documentation',
                'file_path' => 'downloads/tutorial-cctv.pdf',
                'file_name' => 'Tutorial_CCTV_Setup.pdf',
                'file_size' => 3072000, // 3MB
                'file_type' => 'application/pdf',
                'version' => '1.2',
                'release_date' => '2025-01-20',
                'product_id' => Product::where('category', 'cctv')->first()?->id,
                'is_active' => true,
                'order' => 3,
            ],

            // Utilities
            [
                'title' => 'POS Configuration Tool',
                'description' => 'Tool untuk konfigurasi cepat sistem POS, backup database, dan export laporan.',
                'category' => 'utility',
                'file_path' => 'downloads/pos-config-tool.zip',
                'file_name' => 'POS_Config_Tool_v3.1.zip',
                'file_size' => 10240000, // 10MB
                'file_type' => 'application/zip',
                'version' => '3.1',
                'release_date' => '2025-02-10',
                'product_id' => null,
                'is_active' => true,
                'order' => 1,
            ],
            [
                'title' => 'Database Backup Utility',
                'description' => 'Utility untuk backup dan restore database kasir secara otomatis dengan schedule.',
                'category' => 'utility',
                'file_path' => 'downloads/db-backup-utility.exe',
                'file_name' => 'DB_Backup_Utility_v2.0.exe',
                'file_size' => 8192000, // 8MB
                'file_type' => 'application/x-msdownload',
                'version' => '2.0',
                'release_date' => '2025-01-25',
                'product_id' => null,
                'is_active' => true,
                'order' => 2,
            ],
            [
                'title' => 'Network Scanner Tool',
                'description' => 'Tool untuk scan jaringan, cek koneksi perangkat POS, printer, dan CCTV.',
                'category' => 'utility',
                'file_path' => 'downloads/network-scanner.zip',
                'file_name' => 'Network_Scanner_v1.5.zip',
                'file_size' => 4096000, // 4MB
                'file_type' => 'application/zip',
                'version' => '1.5',
                'release_date' => '2025-02-05',
                'product_id' => null,
                'is_active' => true,
                'order' => 3,
            ],

            // Drivers
            [
                'title' => 'Printer Thermal Driver Windows 10/11',
                'description' => 'Driver universal untuk printer thermal 58mm dan 80mm. Support Windows 10 dan 11.',
                'category' => 'driver',
                'file_path' => 'downloads/thermal-printer-driver.zip',
                'file_name' => 'Thermal_Printer_Driver_Win10_11.zip',
                'file_size' => 15360000, // 15MB
                'file_type' => 'application/zip',
                'version' => '4.2',
                'release_date' => '2025-01-30',
                'product_id' => Product::where('category', 'peripheral')->first()?->id,
                'is_active' => true,
                'order' => 1,
            ],
            [
                'title' => 'Barcode Scanner Driver',
                'description' => 'Driver untuk barcode scanner USB dan wireless. Kompatibel dengan semua sistem POS.',
                'category' => 'driver',
                'file_path' => 'downloads/barcode-scanner-driver.exe',
                'file_name' => 'Barcode_Scanner_Driver_v3.0.exe',
                'file_size' => 6144000, // 6MB
                'file_type' => 'application/x-msdownload',
                'version' => '3.0',
                'release_date' => '2025-02-08',
                'product_id' => null,
                'is_active' => true,
                'order' => 2,
            ],
            [
                'title' => 'CCTV DVR Driver Pack',
                'description' => 'Driver lengkap untuk DVR CCTV berbagai merk. Include software remote viewing.',
                'category' => 'driver',
                'file_path' => 'downloads/cctv-dvr-driver.zip',
                'file_name' => 'CCTV_DVR_Driver_Pack_v5.1.zip',
                'file_size' => 51200000, // 50MB
                'file_type' => 'application/zip',
                'version' => '5.1',
                'release_date' => '2025-02-12',
                'product_id' => Product::where('category', 'cctv')->first()?->id,
                'is_active' => true,
                'order' => 3,
            ],
        ];

        foreach ($downloads as $download) {
            Download::updateOrCreate(
                ['title' => $download['title']],
                $download
            );
        }
    }
}
