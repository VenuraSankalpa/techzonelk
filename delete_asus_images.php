<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$p = App\Models\Product::where('name', 'Asus Rog Strix G16')->first();
if ($p) {
    // Delete the 3 most recent images
    $images = App\Models\ProductImage::where('product_id', $p->id)
                ->orderBy('id', 'desc')
                ->take(3)
                ->get();
                
    foreach ($images as $img) {
        $filePath = public_path($img->image_path);
        if (file_exists($filePath)) {
            unlink($filePath);
        }
        $img->delete();
        echo "Deleted image ID: " . $img->id . "\n";
    }
}
echo "Done.\n";
