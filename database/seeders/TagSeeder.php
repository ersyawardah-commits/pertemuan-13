<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    public function run(): void
    {
        $tags = ['promo', 'baru', 'terlaris', 'diskon', 'limited', 'best-seller', 'hot', 'murah', 'premium', 'grosir'];

        foreach ($tags as $tag) {
            Tag::create(['name' => $tag]);
        }
    }
}