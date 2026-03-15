<?php

namespace App\Http\Controllers\Admin;

use App\Models\Cart;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CartController extends Controller
{
    public function abandoned()
    {
        // Se consideran abandonados si no se han actualizado en 1 hora
        $carts = Cart::with('user')
            ->where('updated_at', '<', now()->subHours(1))
            ->orderBy('updated_at', 'desc')
            ->get();

        return view('admin.carts.abandoned', compact('carts'));
    }
}
