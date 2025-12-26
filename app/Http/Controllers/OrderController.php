<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index(Request $request)
    {

        if (!Auth::check()) {
            return redirect()
                ->route('login')
                ->with('swal_error', 'Please login first.');
        }
        
        $orders = Order::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('Order.index', compact('orders'));
    }

    public function show(Request $request, Order $order)
    {

        if (!Auth::check()) {
            return response()->json([
                'status' => 'error',
                'message' => 'Please login first.'
            ], 401);
        }
        
        abort_if($order->user_id !== $request->user()->id, 403);

        $order->load('items');

        return view('Order.receipt', compact('order'));
    }
}
