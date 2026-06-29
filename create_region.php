<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

if(!\App\Models\CustomField::where('name','region')->exists()) {
    \App\Models\CustomField::create([
        'form_id' => 3,
        'name' => 'region',
        'label' => 'ภูมิภาค',
        'type' => 'select',
        'options' => "กรุงเทพมหานคร\nภาคกลาง\nภาคเหนือ\nภาคอีสาน\nภาคใต้",
        'is_required' => 0,
        'order' => 15
    ]);
    echo "Created region field\n";
} else {
    echo "Region field already exists\n";
}
