<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$products = App\Models\Product::with('images')->orderBy('id', 'desc')->take(10)->get();
foreach ($products as $p) {
    echo "ID " . $p->id . " : " . $p->name . "\n";
    foreach ($p->images as $img) {
        echo " - " . $img->image_path . "\n";
    }
}
