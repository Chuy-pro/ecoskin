<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Bálsamos',            'description' => 'Bálsamos hidratantes y reparadores naturales.'],
            ['name' => 'Mascarillas en Polvo', 'description' => 'Mascarillas faciales en polvo para todo tipo de piel.'],
            ['name' => 'Cremas Faciales',      'description' => 'Cremas para el cuidado y nutrición del rostro.'],
            ['name' => 'Cremas Corporales',    'description' => 'Cremas hidratantes y nutritivas para el cuerpo.'],
            ['name' => 'Jabones',              'description' => 'Jabones artesanales con ingredientes naturales.'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(
                ['slug' => Str::slug($cat['name'])],
                ['name' => $cat['name'], 'description' => $cat['description']]
            );
        }
    }
}
