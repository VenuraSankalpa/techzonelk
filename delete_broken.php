<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$p = App\Models\Product::find(120);
if ($p) {
    echo "Deleting product: " . $p->name . "\n";
    $p->delete();
} else {
    echo "Product 120 not found.\n";
}
