<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TasteSeeder extends Seeder
{
    public function run(): void
    {
        $tastes = [
            [
                'name' => 'Pedas',
                'description' => 'Cita rasa pedas dari cabai dan rempah.',
            ],
            [
                'name' => 'Manis',
                'description' => 'Cita rasa manis dari gula, kecap, dan bahan lainnya.',
            ],
            [
                'name' => 'Gurih',
                'description' => 'Cita rasa gurih dari bumbu dan bahan masakan.',
            ],
            [
                'name' => 'Asam',
                'description' => 'Cita rasa asam yang segar.',
            ],
            [
                'name' => 'Asin',
                'description' => 'Cita rasa asin dari garam dan bahan lainnya.',
            ],
            [
                'name' => 'Pahit',
                'description' => 'Cita rasa pahit yang khas dari bahan tertentu.',
            ],
        ];

        foreach ($tastes as $taste) {
            DB::table('tastes')->updateOrInsert(
                ['slug' => Str::slug($taste['name'])],
                [
                    'name' => $taste['name'],
                    'description' => $taste['description'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );
        }
    }
}
