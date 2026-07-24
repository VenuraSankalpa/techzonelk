<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$p = App\Models\Product::where('name', 'LIKE', '%ProDesk%')->first();
if($p) {
    echo "Found product: " . $p->id . " - " . $p->name . "\n";
    foreach($p->images as $img) {
        $path = public_path('storage/' . $img->image_path);
        if (file_exists($path)) {
            unlink($path);
        }
        $img->delete();
    }
    echo "Images deleted.\n";
} else {
    echo "Product not found.\n";
}
