<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$pcIds = [79, 80, 81, 111, 112, 113, 114];
$updated = App\Models\Product::whereIn('id', $pcIds)->update(['category_id' => 2]);

echo "Moved $updated products to Gaming PCs category.\n";
