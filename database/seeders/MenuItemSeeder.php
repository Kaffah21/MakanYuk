<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\MenuItem;
use App\Models\Category;

class MenuItemSeeder extends Seeder
{
    public function run()
    {
        $makanan = Category::where('slug', 'makanan')->first();
        $minuman = Category::where('slug', 'minuman')->first();

        $items = [
            ['category_id' => $makanan->id, 'name' => 'Nasi Goreng', 'slug' => 'nasi-goreng', 'description' => 'Nasi goreng spesial', 'price' => 25000],
            ['category_id' => $makanan->id, 'name' => 'Ayam Goreng', 'slug' => 'ayam-goreng', 'description' => 'Ayam goreng renyah', 'price' => 30000],
            ['category_id' => $minuman->id, 'name' => 'Es Teh', 'slug' => 'es-teh', 'description' => 'Es teh manis', 'price' => 7000],
            ['category_id' => $minuman->id, 'name' => 'Kopi', 'slug' => 'kopi', 'description' => 'Kopi panas', 'price' => 12000],
        ];

        foreach ($items as $it) {
            MenuItem::firstOrCreate(['slug' => $it['slug']], $it);
        }
    }
}
