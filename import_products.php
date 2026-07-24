<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use App\Models\Category;
use App\Models\ProductImage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\File;

// Delete dummy products
ProductImage::whereNotNull('id')->delete();
Product::whereNotNull('id')->delete();

$targetDir = storage_path('app/public/products');
if (!File::exists($targetDir)) {
    File::makeDirectory($targetDir, 0755, true);
}

$sourceDir = public_path('assets/images/products');
$files = File::files($sourceDir);

$cats = ['Gaming Laptops', 'Gaming PCs', 'Smartphones', 'Components', 'Accessories'];
$catIds = [];
foreach($cats as $c) {
    $cat = Category::firstOrCreate(['name' => $c], ['slug' => Str::slug($c)]);
    $catIds[$c] = $cat->id;
}

$count = 0;
foreach ($files as $file) {
    $filename = $file->getFilename();
    $nameWithoutExt = pathinfo($filename, PATHINFO_FILENAME);
    $title = ucwords(str_replace('-', ' ', $nameWithoutExt));

    $lower = strtolower($title);
    if (Str::contains($lower, ['iphone', 'galaxy', 'poco', 'redmi', 'pixel'])) {
        $catId = $catIds['Smartphones'];
    } elseif (Str::contains($lower, ['rtx', 'ram', 'motherboard', 'ryzen', 'intel', 'i5', 'i7', 'ssd', 'pro'])) {
        $catId = $catIds['Components'];
        // fix for samsung 990 pro
        if(Str::contains($lower, 'samsung') && Str::contains($lower, 'pro') && !Str::contains($lower, 'galaxy')){
             $catId = $catIds['Components'];
        }
    } elseif (Str::contains($lower, ['mouse', 'keyboard', 'headset', 'controller', 'webcam', 'pad', 'kraken'])) {
        $catId = $catIds['Accessories'];
    } elseif (Str::contains($lower, ['pc', 'desktop', 'tower', 'aurora'])) {
        $catId = $catIds['Gaming PCs'];
    } else {
        $catId = $catIds['Gaming Laptops']; 
    }

    $product = Product::create([
        'category_id' => $catId,
        'name' => $title,
        'slug' => Str::slug($title . '-' . uniqid()),
        'description' => "High quality $title with official warranty.",
        'price' => rand(15000, 450000),
        'stock' => rand(10, 50),
        'is_active' => true,
    ]);

    $newFilename = uniqid() . '_' . $filename;
    File::copy($file->getPathname(), $targetDir . '/' . $newFilename);

    ProductImage::create([
        'product_id' => $product->id,
        'image_path' => 'products/' . $newFilename,
        'is_main' => true,
    ]);
    $count++;
}

echo "Successfully imported $count products with images!\n";
