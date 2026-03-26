<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

// Remove (250g) from name
$p = App\Models\Product::where('name', 'like', 'Crema Corporal Cacao Nutritiva%')->first();
if ($p) {
    if (strpos($p->name, '(250g)') !== false) {
        $p->name = trim(str_replace('(250g)', '', $p->name));
        $p->save();
    }
}

// Add (250g) to the description of all products in the category "Cremas Corporales"
$cat = App\Models\Category::where('name', 'Cremas Corporales')->first();
if ($cat) {
    $products = App\Models\Product::where('category_id', $cat->id)->get();
    foreach ($products as $prod) {
        if (strpos($prod->description, '(250g)') === false && strpos($prod->description, 'Peso:') === false) {
            $prod->description = $prod->description . ' Presentación en tubo de 250g.';
            $prod->save();
            echo "Actualizado: " . $prod->name . "\n";
        }
    }
}
echo "Proceso terminado.\n";
