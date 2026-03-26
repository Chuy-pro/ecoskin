<?php

namespace App\Http\Controllers\Admin;

use App\Models\Order;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
    public function index()
    {
        $orders = Order::with('user')->orderBy('created_at', 'desc')->get();
        return view('admin.orders.index', compact('orders'));
    }

    public function show(Order $order)
    {
        $order->load(['user', 'items.product']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|string|in:pending,processing,shipped,completed,cancelled',
        ]);

        $order->status = $request->status;
        $order->save();

        if ($request->ajax()) {
            return response()->json(['success' => true, 'message' => 'Estado actualizado correctamente.']);
        }

        return redirect()->back()->with('success', 'Estado del pedido actualizado correctamente.');
    }

    public function bulkStatusUpdate(Request $request)
    {
        $request->validate([
            'ids' => 'required|array',
            'ids.*' => 'exists:orders,id',
            'status' => 'required|string|in:pending,processing,shipped,completed,cancelled',
        ]);

        Order::whereIn('id', $request->ids)->update(['status' => $request->status]);

        return response()->json([
            'success' => true,
            'message' => count($request->ids) . ' pedidos actualizados correctamente.',
            'ids' => $request->ids,
            'status' => $request->status
        ]);
    }
}
