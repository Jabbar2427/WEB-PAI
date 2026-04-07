<?php

// Script to populate slugs for existing posts
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Post;
use Illuminate\Support\Str;

$posts = Post::whereNull('slug')->orWhere('slug', '')->get();

foreach ($posts as $post) {
    $post->slug = Str::slug($post->judul) . '-' . $post->id;
    $post->saveQuietly();
    echo "Post #{$post->id}: {$post->slug}\n";
}

echo "\nDone! Updated: " . $posts->count() . " posts.\n";
