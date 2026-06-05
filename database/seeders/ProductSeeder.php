<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['category_id' => 1, 'name' => 'Laptop Asus ROG', 'price' => 15000000, 'stock' => 5],
            ['category_id' => 1, 'name' => 'HP Samsung S24', 'price' => 12000000, 'stock' => 10],
            ['category_id' => 1, 'name' => 'TV Xiaomi 43 inch', 'price' => 4000000, 'stock' => 7],
            ['category_id' => 1, 'name' => 'Headset Logitech', 'price' => 800000, 'stock' => 20],
            ['category_id' => 2, 'name' => 'Kaos Polos', 'price' => 50000, 'stock' => 100],
            ['category_id' => 2, 'name' => 'Jeans Levis', 'price' => 500000, 'stock' => 30],
            ['category_id' => 2, 'name' => 'Sepatu Nike', 'price' => 1200000, 'stock' => 15],
            ['category_id' => 2, 'name' => 'Tas Eiger', 'price' => 350000, 'stock' => 25],
            ['category_id' => 3, 'name' => 'Chitato 68gr', 'price' => 10000, 'stock' => 200],
            ['category_id' => 3, 'name' => 'Coca Cola 1L', 'price' => 15000, 'stock' => 150],
            ['category_id' => 3, 'name' => 'Silverqueen', 'price' => 20000, 'stock' => 80],
            ['category_id' => 3, 'name' => 'Indomie Goreng', 'price' => 3500, 'stock' => 500],
            ['category_id' => 4, 'name' => 'Buku Tulis Sidu', 'price' => 5000, 'stock' => 300],
            ['category_id' => 4, 'name' => 'Pulpen Pilot', 'price' => 8000, 'stock' => 250],
            ['category_id' => 4, 'name' => 'Novel Laskar Pelangi', 'price' => 75000, 'stock' => 40],
            ['category_id' => 4, 'name' => 'Kamus Inggris', 'price' => 120000, 'stock' => 35],
            ['category_id' => 5, 'name' => 'Bola Adidas', 'price' => 300000, 'stock' => 20],
            ['category_id' => 5, 'name' => 'Raket Yonex', 'price' => 450000, 'stock' => 15],
            ['category_id' => 5, 'name' => 'Matras Yoga', 'price' => 150000, 'stock' => 30],
            ['category_id' => 5, 'name' => 'Dumbell 5kg', 'price' => 100000, 'stock' => 50],
        ];

        $allTags = Tag::all();

        foreach ($products as $prod) {
            $product = Product::create($prod);
            // Hubungin ke 1-3 tag random
            $product->tags()->attach(
                $allTags->random(rand(1, 3))->pluck('id')->toArray()
            );
        }
    }
}