<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$p = App\Models\Product::where('name', 'Alienware Aurora')->first();
$specs = is_string($p->specifications) ? json_decode($p->specifications, true) : $p->specifications;
var_dump($specs);
