<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Jobs\ProcessOrder;

class CheckoutController extends Controller
{
    /**
     * Handle checkout request
     */
    public function store(Request $request)
    {
        // ✅ 1. Validate request
        $data = $request->validate([
            'address' => 'required|string',
            'phone'   => 'required|string',
        ]);

        // ✅ 2. Create order (light operation)
        $order = Order::create([
            'user_id' => $request->user()->id,
            'shipping_address' => $data['address'],
            'customer_phone' => $data['phone'],
            'status' => 'pending',
        ]);

        // ✅ 3. Dispatch heavy logic to queue
        ProcessOrder::dispatch($order);

        // ✅ 4. Respond immediately
        return response()->json([
            'message' => 'Checkout initiated',
            'order_id' => $order->id,
        ], 201);
    }
}
