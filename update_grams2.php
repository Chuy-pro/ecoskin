<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
$p = App\Models\Product::where('name', 'Crema Corporal Cacao Nutritiva')->first();
if ($p) {
    $p->name = 'Crema Corporal Cacao Nutritiva (250g)';
    $p->save();
    echo "Hecho";
}
