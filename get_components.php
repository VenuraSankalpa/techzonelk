<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$products = App\Models\Product::where('category_id', 4)->get();
foreach ($products as $p) {
    echo "ID: {$p->id} - Name: {$p->name}\n";
}
