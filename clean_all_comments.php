<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

function removeCommentsFromPHP($file) {
    $source = file_get_contents($file);
    $output = '';
    $tokens = token_get_all($source);
    
    foreach ($tokens as $token) {
        if (is_string($token)) {
            $output .= $token;
        } else {
            list($id, $text) = $token;
            if ($id === T_COMMENT || $id === T_DOC_COMMENT) {
                // If it's a comment, replace with empty string, but keep newlines to maintain line numbers loosely if we wanted,
                // or just remove it completely. We will just remove it.
                continue;
            } else {
                $output .= $text;
            }
        }
    }
    file_put_contents($file, $output);
}

function removeCommentsFromBlade($file) {
    $content = file_get_contents($file);
    
    // Remove Blade comments {{-- comment --}}
    $content = preg_replace('/{{--.*?--}}/s', '', $content);
    
    // Remove HTML comments <!-- comment -->
    $content = preg_replace('/<!--.*?-->/s', '', $content);
    
    file_put_contents($file, $content);
}

$files = \Illuminate\Support\Facades\File::allFiles(base_path('app'));
$files = array_merge($files, \Illuminate\Support\Facades\File::allFiles(base_path('routes')));
$files = array_merge($files, \Illuminate\Support\Facades\File::allFiles(base_path('resources/views')));
// Also clean config? User said "files inside", config usually has standard laravel comments. Let's skip config so we don't break default comments unless they want it.
// The user likely means their custom code (app, routes, views).

$count = 0;
foreach ($files as $file) {
    $path = $file->getPathname();
    if (str_ends_with($path, '.blade.php')) {
        removeCommentsFromBlade($path);
        $count++;
    } elseif (str_ends_with($path, '.php')) {
        removeCommentsFromPHP($path);
        $count++;
    }
}
echo "Removed comments from $count files.\n";
