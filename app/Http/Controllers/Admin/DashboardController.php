<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Product;
use App\Models\Order;
use App\Models\Cart;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'products' => Product::count(),
            'users' => User::count(),
            'orders' => Order::count(),
            'abandoned_carts' => Cart::where('updated_at', '<', now()->subHours(1))->count(),
        ];

        $recent_orders = Order::with('user')->orderBy('created_at', 'desc')->take(5)->get();
        $recent_users = User::orderBy('created_at', 'desc')->take(5)->get();

        return view('admin.dashboard', compact('stats', 'recent_orders', 'recent_users'));
    }
}
