<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\Cart;
use App\Models\OrderItem;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class ProcessOrder implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public Order $order;

    /**
     * Create a new job instance.
     */
    public function __construct(Order $order)
    {
        $this->order = $order;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        DB::transaction(function () {

            // 1️⃣ Get cart items
            $cartItems = Cart::with('product')
                ->where('user_id', $this->order->user_id)
                ->get();

            if ($cartItems->isEmpty()) {
                throw new \Exception('Cart is empty');
            }

            $total = 0;

            // 2️⃣ Create order items + deduct stock
            foreach ($cartItems as $item) {

                if ($item->product->stock < $item->quantity) {
                    throw new \Exception(
                        "Insufficient stock for {$item->product->name}"
                    );
                }

                OrderItem::create([
                    'order_id' => $this->order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price, // snapshot price
                ]);

                $item->product->decrement('stock', $item->quantity);

                $total += $item->quantity * $item->product->price;
            }

            // 3️⃣ Update order total + status
            $this->order->update([
                'total_amount' => $total,
                'status' => 'paid', // later replace with payment flow
            ]);

            // 4️⃣ Clear cart
            Cart::where('user_id', $this->order->user_id)->delete();
        });
    }
}
