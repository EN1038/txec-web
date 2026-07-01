<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$article = App\Models\Article::where('title', 'like', '%Gemini%')->first();
if ($article) {
    echo "CONTENT:\n";
    echo substr($article->content, 0, 500); // Print first 500 chars to see if there are empty paragraphs
} else {
    echo 'Not found';
}
