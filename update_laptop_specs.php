<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$specs = [
    'Acer Nitro V15' => 'Acer Nitro V15 is a powerful gaming laptop designed for gamers and creators. It is equipped with the latest Intel Core i5/i7 or AMD Ryzen processors with NVIDIA GeForce RTX graphics for smooth gaming and high-performance tasks. It comes with DDR5 RAM, fast PCIe NVMe SSD storage, and a Full HD high refresh rate display for an immersive viewing experience. The laptop features advanced cooling technology, Windows 11 operating system, and reliable warranty support.',
    'Acer Predator Helios' => 'Acer Predator Helios is a premium gaming laptop built for high-performance gaming and professional workloads. It features powerful Intel Core processors, NVIDIA GeForce RTX series graphics, high-speed DDR5 memory, and PCIe NVMe SSD storage. The high refresh rate display delivers smooth visuals with excellent color accuracy. Advanced thermal management, RGB keyboard, Windows 11 support, and durable build quality make it ideal for demanding users.',
    'Asus Rog Strix G16' => 'Asus ROG Strix G16 is a high-performance gaming laptop designed for competitive gaming and creative work. It comes with Intel Core processors, NVIDIA GeForce RTX graphics, DDR5 RAM, and high-speed SSD storage. The 16-inch high refresh rate display provides smooth gameplay and detailed visuals. With advanced cooling technology, RGB lighting, Windows 11, and premium gaming features, it delivers an exceptional gaming experience.',
    'Asus Tuf A15' => 'Asus TUF A15 is a durable gaming laptop featuring AMD Ryzen processors and NVIDIA GeForce RTX graphics. It provides excellent performance with DDR5 memory and fast NVMe SSD storage. The laptop includes a Full HD high refresh rate display, military-grade durability, efficient cooling system, and Windows 11 operating system. It is suitable for gaming, programming, and everyday professional use.',
    'Asus Tuf F15' => 'Asus TUF F15 delivers reliable gaming performance with Intel Core processors and NVIDIA GeForce RTX graphics. It includes DDR5 RAM, PCIe NVMe SSD storage, and a high refresh rate display for smooth visuals. The durable chassis, advanced cooling system, RGB keyboard, and Windows 11 support provide a powerful and dependable gaming experience.',
    'Hp Victus 15' => 'HP Victus 15 is a versatile gaming laptop designed for gaming, studies, and professional tasks. It features Intel Core or AMD Ryzen processors, NVIDIA GeForce RTX graphics, DDR5 RAM, and fast SSD storage. The Full HD display provides clear visuals, while the advanced cooling system ensures stable performance. It comes with Windows 11 and reliable HP warranty support.',
    'Lenovo Legion 5' => 'Lenovo Legion 5 is a premium gaming laptop offering powerful performance with AMD Ryzen or Intel Core processors and NVIDIA GeForce RTX graphics. It features high-speed DDR5 memory, PCIe SSD storage, and a high refresh rate display for smooth gaming. The advanced cooling system, durable design, RGB keyboard, and Windows 11 support make it suitable for gamers and creators.',
    'Lenovo Loq 15' => 'Lenovo LOQ 15 is a performance-focused gaming laptop equipped with powerful processors and NVIDIA GeForce RTX graphics. It offers fast DDR5 memory, NVMe SSD storage, and a Full HD high refresh rate display. The laptop provides efficient cooling, strong build quality, and Windows 11 support for gaming and productivity applications.',
    'Msi Cyborg 15' => 'MSI Cyborg 15 is a stylish gaming laptop featuring Intel Core processors and NVIDIA GeForce RTX graphics. It includes DDR5 RAM, PCIe NVMe SSD storage, and a high refresh rate display for smooth performance. The lightweight design, efficient cooling system, RGB keyboard, and Windows 11 operating system make it a great choice for modern gamers.',
    'Msi Katana Gf66' => 'MSI Katana GF66 is a powerful gaming laptop designed for high-performance gaming. It comes with Intel Core processors, NVIDIA GeForce RTX graphics, DDR4/DDR5 memory, and fast SSD storage. The high refresh rate display provides smooth gaming visuals, while the Cooler Boost technology helps maintain stable performance during heavy workloads.',
    'Msi Thin 15' => 'MSI Thin 15 is a lightweight gaming laptop that combines portability with strong performance. It features Intel Core processors, NVIDIA GeForce RTX graphics, DDR5 RAM, and NVMe SSD storage. The Full HD display, advanced cooling system, Windows 11 support, and slim design make it suitable for gaming, studying, and professional tasks.',
    'Razer Blade 16' => 'Razer Blade 16 is a premium gaming laptop built for professional gamers and creators. It features high-end Intel Core processors, NVIDIA GeForce RTX graphics, DDR5 memory, and ultra-fast SSD storage. The advanced display technology provides exceptional image quality, while the CNC aluminum design, advanced cooling, RGB keyboard, and Windows 11 deliver a premium user experience.'
];

$count = 0;
foreach ($specs as $name => $spec) {
    $product = App\Models\Product::where('name', $name)->first();
    if ($product) {
        $product->specifications = json_encode(['Description' => $spec]);
        $product->save();
        $count++;
    } else {
        echo "Not found: $name\n";
    }
}
echo "Updated $count laptop products successfully.\n";
