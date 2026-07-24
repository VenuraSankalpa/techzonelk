<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$p = App\Models\Product::find(120);
if ($p) {
    echo "Found by ID 120: " . $p->name . "\n";
    foreach($p->images as $img) {
        @unlink(public_path($img->image_path));
        $img->delete();
    }
}
$p2 = App\Models\Product::where('name', 'LIKE', '%HP Pro%')->first();
if ($p2) {
    echo "Found by name: " . $p2->name . "\n";
}
