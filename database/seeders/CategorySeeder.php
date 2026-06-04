<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run()
    {
        $cats = [
            ['name' => 'Makanan', 'slug' => 'makanan', 'description' => 'Berbagai makanan'],
            ['name' => 'Minuman', 'slug' => 'minuman', 'description' => 'Berbagai minuman'],
            ['name' => 'Snack', 'slug' => 'snack', 'description' => 'Camilan dan snack'],
        ];
        foreach ($cats as $c) {
            Category::firstOrCreate(['slug' => $c['slug']], $c);
        }
    }
}
