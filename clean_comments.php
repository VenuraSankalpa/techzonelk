<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$files = \Illuminate\Support\Facades\File::allFiles(base_path('app'));
$files = array_merge($files, \Illuminate\Support\Facades\File::allFiles(base_path('routes')));
$files = array_merge($files, \Illuminate\Support\Facades\File::allFiles(base_path('resources/views')));

foreach ($files as $file) {
    $content = file_get_contents($file->getPathname());
    $updatedContent = $content;
    $hasSinhala = false;

    // Remove single line comments containing Sinhala characters
    $updatedContent = preg_replace_callback('/\/\/.*$/m', function($matches) use (&$hasSinhala) {
        if (preg_match('/[\x{0D80}-\x{0DFF}]/u', $matches[0])) {
            $hasSinhala = true;
            return '';
        }
        return $matches[0];
    }, $updatedContent);

    // Remove multi-line comments containing Sinhala characters
    $updatedContent = preg_replace_callback('/\/\*.*?\*\//s', function($matches) use (&$hasSinhala) {
        if (preg_match('/[\x{0D80}-\x{0DFF}]/u', $matches[0])) {
            $hasSinhala = true;
            return '';
        }
        return $matches[0];
    }, $updatedContent);
    
    // Remove blade comments containing Sinhala characters
    $updatedContent = preg_replace_callback('/{{--.*?--}}/s', function($matches) use (&$hasSinhala) {
        if (preg_match('/[\x{0D80}-\x{0DFF}]/u', $matches[0])) {
            $hasSinhala = true;
            return '';
        }
        return $matches[0];
    }, $updatedContent);

    if ($hasSinhala) {
        file_put_contents($file->getPathname(), $updatedContent);
        echo "Cleaned: " . $file->getRelativePathname() . "\n";
    }
}
echo "Done.\n";
