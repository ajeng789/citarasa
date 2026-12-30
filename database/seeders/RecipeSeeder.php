<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RecipeSeeder extends Seeder
{
    public function run(): void
    {
        $recipes = [
            [
                'name' => 'Ayam Geprek',
                'category' => 'Makanan Berat',
                'description' => 'Ayam goreng tepung yang digeprek bersama sambal pedas dan disajikan dengan nasi hangat.',
                'cooking_time' => 40,
                'difficulty' => 'Sedang',
                'servings' => 2,
                'tastes' => ['Pedas', 'Gurih'],
                'ingredients' => [
                    ['name' => 'Ayam', 'quantity' => '2 potong'],
                    ['name' => 'Tepung terigu', 'quantity' => '100 gram'],
                    ['name' => 'Telur', 'quantity' => '1 butir'],
                    ['name' => 'Bawang putih', 'quantity' => '3 siung'],
                    ['name' => 'Cabai rawit', 'quantity' => '10 buah'],
                    ['name' => 'Garam', 'quantity' => '1/2 sendok teh'],
                    ['name' => 'Minyak goreng', 'quantity' => 'Secukupnya'],
                    ['name' => 'Nasi putih', 'quantity' => '2 porsi'],
                ],
                'steps' => [
                    'Bersihkan ayam, kemudian lumuri dengan bawang putih dan garam.',
                    'Celupkan ayam ke dalam telur, lalu balurkan dengan tepung terigu.',
                    'Goreng ayam hingga matang dan berwarna keemasan.',
                    'Haluskan cabai rawit bersama sedikit garam.',
                    'Letakkan ayam goreng di atas sambal, kemudian geprek hingga bumbu merata.',
                    'Sajikan ayam geprek bersama nasi putih hangat.',
                ],
            ],
            [
                'name' => 'Rawon',
                'category' => 'Makanan Berkuah',
                'description' => 'Sup daging sapi khas Jawa Timur dengan kuah hitam dari kluwek dan rempah-rempah.',
                'cooking_time' => 90,
                'difficulty' => 'Sedang',
                'servings' => 4,
                'tastes' => ['Gurih', 'Asin'],
                'ingredients' => [
                    ['name' => 'Daging sapi', 'quantity' => '500 gram'],
                    ['name' => 'Kluwek', 'quantity' => '4 buah'],
                    ['name' => 'Bawang merah', 'quantity' => '6 siung'],
                    ['name' => 'Bawang putih', 'quantity' => '4 siung'],
                    ['name' => 'Serai', 'quantity' => '2 batang'],
                    ['name' => 'Daun jeruk', 'quantity' => '4 lembar'],
                    ['name' => 'Jahe', 'quantity' => '2 cm'],
                    ['name' => 'Garam', 'quantity' => 'Secukupnya'],
                    ['name' => 'Air', 'quantity' => '1,5 liter'],
                ],
                'steps' => [
                    'Potong daging sapi menjadi ukuran kecil, kemudian rebus hingga mulai empuk.',
                    'Haluskan bawang merah, bawang putih, jahe, dan isi kluwek.',
                    'Tumis bumbu halus hingga harum.',
                    'Masukkan serai dan daun jeruk ke dalam tumisan.',
                    'Masukkan tumisan bumbu ke dalam rebusan daging.',
                    'Masak hingga daging empuk dan kuah berwarna hitam pekat.',
                    'Tambahkan garam sesuai selera, lalu sajikan selagi hangat.',
                ],
            ],
            [
                'name' => 'Klepon',
                'category' => 'Jajanan',
                'description' => 'Kue tradisional berbentuk bulat dengan isian gula merah cair dan balutan kelapa parut.',
                'cooking_time' => 35,
                'difficulty' => 'Sedang',
                'servings' => 4,
                'tastes' => ['Manis', 'Gurih'],
                'ingredients' => [
                    ['name' => 'Tepung ketan', 'quantity' => '250 gram'],
                    ['name' => 'Gula merah', 'quantity' => '100 gram'],
                    ['name' => 'Kelapa parut', 'quantity' => '150 gram'],
                    ['name' => 'Air hangat', 'quantity' => '150 ml'],
                    ['name' => 'Pasta pandan', 'quantity' => '1 sendok teh'],
                    ['name' => 'Garam', 'quantity' => '1/4 sendok teh'],
                ],
                'steps' => [
                    'Campurkan tepung ketan, pasta pandan, dan air hangat sedikit demi sedikit.',
                    'Uleni hingga adonan dapat dibentuk dan tidak lengket.',
                    'Potong gula merah menjadi bagian kecil untuk isian.',
                    'Ambil sedikit adonan, pipihkan, lalu masukkan gula merah ke bagian tengah.',
                    'Bulatkan adonan hingga isian tertutup rapat.',
                    'Rebus klepon dalam air mendidih hingga mengapung.',
                    'Angkat dan gulingkan klepon pada kelapa parut yang telah dikukus.',
                    'Sajikan klepon selagi hangat.',
                ],
            ],
            [
                'name' => 'Es Cendol',
                'category' => 'Minuman',
                'description' => 'Minuman tradisional dengan cendol, santan, es, dan gula merah cair.',
                'cooking_time' => 20,
                'difficulty' => 'Mudah',
                'servings' => 2,
                'tastes' => ['Manis', 'Gurih'],
                'ingredients' => [
                    ['name' => 'Cendol', 'quantity' => '200 gram'],
                    ['name' => 'Santan', 'quantity' => '300 ml'],
                    ['name' => 'Gula merah', 'quantity' => '150 gram'],
                    ['name' => 'Daun pandan', 'quantity' => '2 lembar'],
                    ['name' => 'Air', 'quantity' => '100 ml'],
                    ['name' => 'Es batu', 'quantity' => 'Secukupnya'],
                ],
                'steps' => [
                    'Rebus gula merah bersama air dan daun pandan hingga larut.',
                    'Saring larutan gula merah, kemudian dinginkan.',
                    'Rebus santan bersama sedikit garam sambil diaduk agar tidak pecah.',
                    'Siapkan gelas saji dan masukkan cendol.',
                    'Tambahkan santan dan larutan gula merah.',
                    'Masukkan es batu secukupnya, lalu sajikan.',
                ],
            ],
        ];

        foreach ($recipes as $recipe) {
            $categoryId = DB::table('categories')
                ->where('name', $recipe['category'])
                ->value('id');

            if (!$categoryId) {
                throw new \RuntimeException(
                    'Kategori tidak ditemukan: ' . $recipe['category']
                );
            }

            $slug = Str::slug($recipe['name']);

            DB::table('recipes')->updateOrInsert(
                ['slug' => $slug],
                [
                    'category_id' => $categoryId,
                    'name' => $recipe['name'],
                    'description' => $recipe['description'],
                    'cooking_time' => $recipe['cooking_time'],
                    'difficulty' => $recipe['difficulty'],
                    'servings' => $recipe['servings'],
                    'is_published' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]
            );

            $recipeId = DB::table('recipes')
                ->where('slug', $slug)
                ->value('id');

            foreach ($recipe['tastes'] as $tasteName) {
                $tasteId = DB::table('tastes')
                    ->where('name', $tasteName)
                    ->value('id');

                if (!$tasteId) {
                    throw new \RuntimeException(
                        'Cita rasa tidak ditemukan: ' . $tasteName
                    );
                }

                DB::table('recipe_taste')->updateOrInsert(
                    [
                        'recipe_id' => $recipeId,
                        'taste_id' => $tasteId,
                    ]
                );
            }

            foreach ($recipe['ingredients'] as $item) {
                DB::table('ingredients')->updateOrInsert(
                    ['name' => $item['name']],
                    [
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );

                $ingredientId = DB::table('ingredients')
                    ->where('name', $item['name'])
                    ->value('id');

                DB::table('recipe_ingredients')->updateOrInsert(
                    [
                        'recipe_id' => $recipeId,
                        'ingredient_id' => $ingredientId,
                    ],
                    [
                        'quantity' => $item['quantity'],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }

            foreach ($recipe['steps'] as $index => $instruction) {
                DB::table('recipe_steps')->updateOrInsert(
                    [
                        'recipe_id' => $recipeId,
                        'step_number' => $index + 1,
                    ],
                    [
                        'instruction' => $instruction,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]
                );
            }
        }
    }
}
