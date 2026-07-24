<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$products = App\Models\Product::with('images', 'category')->latest()->take(30)->get();
foreach ($products as $p) {
    echo "ID: {$p->id} | Name: {$p->name} | Cat: {$p->category->name}\n";
    foreach ($p->images as $img) {
        echo "   -> Img: " . $img->image_path . "\n";
    }
}
