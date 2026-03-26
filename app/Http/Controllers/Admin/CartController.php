<?php

namespace App\Http\Controllers\Admin;

use App\Models\Cart;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Mail\AbandonedCartReminder;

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

    public function sendReminder(Cart $cart)
    {
        try {
            Mail::to($cart->user->email)->send(new AbandonedCartReminder($cart));
            
            return response()->json([
                'success' => true, 
                'message' => 'Recordatorio enviado correctamente a ' . $cart->user->email
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false, 
                'message' => 'Error al enviar el correo: ' . $e->getMessage()
            ], 500);
        }
    }
}
