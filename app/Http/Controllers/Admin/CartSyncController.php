<?php

namespace App\Http\Controllers\Admin;

use App\Models\Cart;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class CartSyncController extends Controller
{
    public function sync(Request $request)
    {
        $request->validate([
            'items' => 'required|array',
        ]);

        Cart::updateOrCreate(
        ['user_id' => auth()->id()],
        ['items' => $request->items]
        );

        return response()->json(['success' => true]);
    }
}
