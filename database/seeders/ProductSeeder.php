<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run()
    {
        // 1. මුලින්ම Categories ටික හදාගන්නවා
        $cats = ['Gaming Laptops', 'Gaming PCs', 'Smartphones', 'Components', 'Accessories'];
        $catIds = [];
        
        foreach($cats as $c) {
            $cat = Category::firstOrCreate(
                ['name' => $c], 
                ['slug' => Str::slug($c)]
            );
            $catIds[$c] = $cat->id;
        }

        // 2. අර කලින් තිබ්බ 60 ම හදනවා (එක Category එකකට 12 ගානේ)
        $products = [];
        for ($i = 1; $i <= 12; $i++) {
            $products[] = ['name' => "ASUS ROG Gaming Laptop 202$i", 'category_id' => $catIds['Gaming Laptops'], 'price' => rand(250000, 600000)];
            $products[] = ['name' => "Custom Build Intel PC V$i", 'category_id' => $catIds['Gaming PCs'], 'price' => rand(150000, 500000)];
            $products[] = ['name' => "Apple iPhone 15 Pro Max - Gen $i", 'category_id' => $catIds['Smartphones'], 'price' => rand(200000, 350000)];
            $products[] = ['name' => "NVIDIA RTX 4070 Ti - Model $i", 'category_id' => $catIds['Components'], 'price' => rand(150000, 250000)];
            $products[] = ['name' => "Logitech Wireless Gaming Mouse $i", 'category_id' => $catIds['Accessories'], 'price' => rand(15000, 35000)];
        }

        // 3. හදපු 60 ම එකපාර Database එකට දානවා
        foreach ($products as $p) {
            Product::create([
                'name' => $p['name'],
                'slug' => Str::slug($p['name'] . '-' . uniqid()),
                'description' => 'Original high quality ' . $p['name'] . ' with official warranty.',
                'price' => $p['price'],
                'stock' => rand(10, 50),
                'category_id' => $p['category_id'],
            ]);
        }
    }
}