<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Makanan Berat',
                'description' => 'Berbagai hidangan utama khas Indonesia.',
            ],
            [
                'name' => 'Makanan Berkuah',
                'description' => 'Aneka hidangan Indonesia dengan kuah.',
            ],
            [
                'name' => 'Jajanan',
                'description' => 'Jajanan tradisional dan modern Indonesia.',
            ],
            [
                'name' => 'Kue dan Dessert',
                'description' => 'Aneka kue dan hidangan penutup.',
            ],
            [
                'name' => 'Minuman',
                'description' => 'Minuman tradisional dan modern Indonesia.',
            ],
            [
                'name' => 'Camilan',
                'description' => 'Beragam camilan khas Nusantara.',
            ],
        ];

        foreach ($categories as $category) {
            DB::table('categories')->updateOrInsert(
                ['slug' => Str::slug($category['name'])],
                [
                    'name' => $category['name'],
                    'description' => $category['description'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
