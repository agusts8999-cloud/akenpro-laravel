<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $customers = [
            [
                'name' => 'PT Retail Indonesia',
                'logo' => null,
                'website' => 'https://retailindonesia.com',
                'is_active' => true,
                'order' => 1,
            ],
            [
                'name' => 'Toko Elektronik Jaya',
                'logo' => null,
                'website' => null,
                'is_active' => true,
                'order' => 2,
            ],
            [
                'name' => 'Warung Makan Sederhana',
                'logo' => null,
                'website' => null,
                'is_active' => true,
                'order' => 3,
            ],
            [
                'name' => 'CV Maju Bersama',
                'logo' => null,
                'website' => 'https://majubersama.co.id',
                'is_active' => true,
                'order' => 4,
            ],
            [
                'name' => 'Toko Bangunan Sejahtera',
                'logo' => null,
                'website' => null,
                'is_active' => true,
                'order' => 5,
            ],
            [
                'name' => 'Restoran Padang Minang',
                'logo' => null,
                'website' => null,
                'is_active' => true,
                'order' => 6,
            ],
        ];

        foreach ($customers as $customer) {
            Customer::updateOrCreate(
                ['name' => $customer['name']],
                $customer
            );
        }
    }
}
