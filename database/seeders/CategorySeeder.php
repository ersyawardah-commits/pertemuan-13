<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Elektronik', 'description' => 'Gadget & elektronik'],
            ['name' => 'Fashion', 'description' => 'Pakaian & aksesoris'],
            ['name' => 'Makanan', 'description' => 'Snack & minuman'],
            ['name' => 'Buku', 'description' => 'Buku & alat tulis'],
            ['name' => 'Olahraga', 'description' => 'Alat olahraga'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}