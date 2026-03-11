<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Cart;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function addToCart(Request $request)
    {
        // Validate the request data
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        // Get the authenticated user
        $user = Auth::user();
        if (!$user) {
            return response()->json([
                'message' => 'Unauthenticated'
            ], 401);
        }
        $cart = Cart::where('user_id', $user->id)->where('product_id', $request->product_id)->first();
        if ($cart) {
            // Update the existing cart item
            $cart->quantity += $request->quantity;
            $cart->total_price = Product::find($request->product_id)->price * $cart->quantity;
            $cart->save();

            $product = Product::find($request->product_id);
            $product->quantity -= $request->quantity;
            $product->save();
            return response()->json(['message' => 'Cart updated successfully', 'cart_item' => $cart], 200);
        }

        // Create a new cart item
        $cartItem = Cart::create([
            'user_id' => $user->id,
            'product_id' => $request->product_id,
            'quantity' => $request->quantity,
            'total_price' => Product::find($request->product_id)->price * $request->quantity,
        ]);
        $cartItem->save();

        return response()->json(['message' => 'Product added to cart successfully', 'cart_item' => $cartItem], 201);
    }

    public function viewCart()
    {
        $user = Auth::user();
        $cartItems = Cart::where('user_id', $user->id)->with('product')->get();

        return response()->json(['cart_items' => $cartItems], 200);
    }

    public function removeFromCart($id)
    {
        $user = auth()->user();
        $cartItem = Cart::where('id', $id)->where('user_id', $user->id)->first();

        if (!$cartItem) {
            return response()->json(['message' => 'Cart item not found'], 404);
        }

        $cartItem->delete();

        return response()->json(['message' => 'Cart item removed successfully'], 200);
    }
}
