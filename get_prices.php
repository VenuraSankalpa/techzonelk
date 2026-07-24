<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$products = App\Models\Product::with('category')->get();

foreach ($products as $p) {
    $cat = $p->category ? $p->category->name : 'Uncategorized';
    echo "- " . $p->name . " ($cat) = Rs " . number_format($p->price, 2) . "\n";
}
