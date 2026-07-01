<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$article = App\Models\Article::where('title', 'like', '%Gemini%')->first();
if ($article) echo $article->content;
else echo 'Not found';
