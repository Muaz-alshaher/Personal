<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\OrderItem;
use App\Models\Oreder;
use Illuminate\Http\Request;

class OrederController extends Controller
{
    public function add_order(Request $request)
    {
        // Validate the request data
        $validatedData = $request->validate([
            'user_id' => 'required|exists:users,id',
            'total_price' => 'required|numeric',
            // 'order_items' => 'required|array',
            // 'order_items.*.product_id' => 'required|exists:products,id',
            // 'order_items.*.quantity' => 'required|integer|min:1',
            // 'order_items.*.total_price' => 'required|numeric',
        ]);

        // Create the order
        $order = Oreder::create([
            'user_id' => $validatedData['user_id'],
            'total_price' => $validatedData['total_price'],
        ]);
        $order->save();

        // Get cart items for the user

        $cartItems = Cart::where('user_id', $validatedData['user_id'])->get();

        // Clear the cart after creating the order
        // Create order items
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item->product_id,
                'quantity' => $item->quantity,
                'total_price' => $item->total_price,
            ]);
            OrderItem::save();
        }

        $cartItems->each->delete();

        return response()->json(['message' => 'Order created successfully', 'order_id' => $order->id], 201);
    }

        public function show_orders()
        {
            $orders = Oreder::with('order_items.product')->get();
            return response()->json(['orders' => $orders], 200);
        }

        public function showAllOrders()
        {
            $orders = Oreder::with('order_items.product')->get();
            return response()->json(['orders' => $orders], 200);
        }

}
