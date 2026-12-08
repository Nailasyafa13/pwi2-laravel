<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuProductSeeder extends Seeder
{
    public function run(): void
    {
        $menus = [
            [
                'name' => 'Nasi Goreng Spesial',
                'price' => 25000,
                'stock' => 20,
                'description' => 'Nasi goreng dengan ayam suwir, telur mata sapi, dan acar segar.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ayam Geprek Sambal Matah',
                'price' => 22000,
                'stock' => 15,
                'description' => 'Ayam krispi geprek dengan sambal matah kecombrang dan lalapan.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mie Ayam Bakso',
                'price' => 18000,
                'stock' => 25,
                'description' => 'Mie kenyal dengan topping ayam kecap, sawi, dan bakso sapi.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Es Teh Manis Jumbo',
                'price' => 7000,
                'stock' => 50,
                'description' => 'Teh seduh segar dengan es batu dan gula asli.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Es Jeruk Peras',
                'price' => 10000,
                'stock' => 30,
                'description' => 'Jeruk peras segar dingin pas untuk menemani menu utama.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        DB::table('products')->insert($menus);
    }
}