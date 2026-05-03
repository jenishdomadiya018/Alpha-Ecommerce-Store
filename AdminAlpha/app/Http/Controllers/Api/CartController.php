<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Cart;
use App\Models\Product;

class CartController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:sanctum');
    }


    // Add product to cart
    public function addToCart(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'nullable|integer|min:1'
        ]);

        $user = $request->user();
        $qty = $request->quantity ?? 1;

        $product = Product::find($request->product_id);

        $cart = Cart::firstOrCreate(
            [
                'user_id' => $user->id,
                'product_id' => $request->product_id
            ],
            [
                'quantity' => 0,
                'price' => $product->price
            ]
        );

        //  increment 
        $cart->increment('quantity', $qty);

        return response()->json([
            'flag' => 1,
            'message' => 'Product added to cart'
        ]);
    }



    // View cart
    public function viewCart(Request $request)
    {
        $cart = Cart::with('product')
            ->where('user_id', $request->user()->id)
            ->get();

        $total = $cart->sum(function ($item) {
            $price = $item->price ?? ($item->product->price ?? 0);
            return $item->quantity * $price;
        });

        return response()->json([
            'flag' => 1,
            'total' => $total,
            'data' => $cart,
        ]);
    }


    // Update cart quantity
    public function updateCart(Request $request)
    {
        $request->validate([
            'cart_id' => 'required|integer',
            'quantity' => 'required|integer|min:1',
        ]);

        $cart = Cart::where('id', $request->cart_id)
            ->where('user_id', $request->user()->id)
            ->first();

        if (!$cart) {
            return response()->json([
                'flag' => 0,
                'message' => 'Cart item not found',
            ], 404);
        }

        $cart->quantity = $request->quantity;
        $cart->save();

        return response()->json([
            'flag' => 1,
            'message' => 'Cart updated successfully',
        ]);
    }


    // Remove single cart item
    public function removeFromCart(Request $request)
    {
        $request->validate(['cart_id' => 'required|integer']);

        $deleted = Cart::where('id', $request->cart_id)
            ->where('user_id', $request->user()->id)
            ->delete();

        if (!$deleted) {
            return response()->json([
                'flag' => 0,
                'message' => 'Cart item not found',
            ], 404);
        }

        return response()->json([
            'flag' => 1,
            'message' => 'Item removed from cart',
        ]);
    }


    //Clear entire cart
    public function clearCart(Request $request)
    {
        Cart::where('user_id', $request->user()->id)->delete();

        return response()->json([
            'flag' => 1,
            'message' => 'Cart cleared successfully',
        ]);
    }
}
