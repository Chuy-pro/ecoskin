<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$updates = [
    'Mascarillas' => ' Presentación en tarro de vidrio de 100g.',
    'Jabones' => ' Barra artesanal de 120g.',
    'Bálsamos' => ' Empaque ecológico de 15g.',
    'Sérums y Aceites' => ' Envase gotero de bambú de 50ml.'
];

foreach ($updates as $catName => $addendum) {
    $cat = App\Models\Category::where('name', $catName)->first();
    if ($cat) {
        $products = App\Models\Product::where('category_id', $cat->id)->get();
        foreach ($products as $prod) {
            // Check if it already has weight
            if (strpos($prod->description, '100g.') === false &&
                strpos($prod->description, '120g.') === false &&
                strpos($prod->description, '15g.') === false &&
                strpos($prod->description, '50ml.') === false) {
                
                $prod->description = $prod->description . $addendum;
                $prod->save();
                echo "Actualizado: " . $prod->name . "\n";
            }
        }
    }
}
echo "Proceso terminado para todas las demás categorías.\n";
