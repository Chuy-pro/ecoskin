<?php
$p = App\Models\Product::where('name', 'Crema Corporal Cacao Nutritiva')->first();
if ($p) {
    $p->name = 'Crema Corporal Cacao Nutritiva (250g)';
    $p->save();
    echo "Actualizado!";
}
