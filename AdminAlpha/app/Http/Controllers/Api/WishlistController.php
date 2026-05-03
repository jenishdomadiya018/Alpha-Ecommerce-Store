<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wishlist;

class WishlistController extends Controller
{
    // Add to Wishlist
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        $wishlist = Wishlist::firstOrCreate([
            'user_id' => auth()->id(),
            'product_id' => $request->product_id
        ]);

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Product added to wishlist'
        ]);
    }

    // Display Wishlist
    public function index()
    {
        $wishlist = Wishlist::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($wishlist->isEmpty()) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Wishlist is empty'
            ]);
        }

        return response()->json([
            'status' => true,
            'flag' => 1,
            'data' => $wishlist
        ]);
    }

    // Remove from Wishlist
    public function remove($product_id)
    {
        $deleted = Wishlist::where('user_id', auth()->id())
            ->where('product_id', $product_id)
            ->delete();

        if ($deleted) {
            return response()->json([
                'status' => true,
                'flag' => 1,
                'message' => 'Product removed from wishlist'
            ]);
        }

        return response()->json([
            'status' => false,
            'flag' => 0,
            'message' => 'Product not found in wishlist'
        ]);
    }
}
