<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$p = App\Models\Product::where('name', 'Acer Nitro V15')->first();
if ($p) {
    // Let's assume they want to remove the 3 recently uploaded ones.
    // We fetch images ordered by ID descending, take 3.
    $images = App\Models\ProductImage::where('product_id', $p->id)
                ->orderBy('id', 'desc')
                ->take(3)
                ->get();
                
    foreach ($images as $img) {
        $filePath = public_path($img->image_path);
        if (file_exists($filePath)) {
            unlink($filePath);
            echo "Deleted file: " . $filePath . "\n";
        }
        $img->delete();
        echo "Deleted DB record: " . $img->id . "\n";
    }
}
echo "Done.\n";
