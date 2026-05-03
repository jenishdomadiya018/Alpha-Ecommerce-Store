<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    // ALL PRODUCTS
    public function index()
    {
        $products = Product::with('category:id,name')
            ->select('id', 'name', 'price', 'stock', 'image', 'category_id')
            ->inRandomOrder()
            ->get();

        return response()->json([
            'status' => true,
            'flag' => 1,
            'data' => $products
        ]);
    }




    public function bestSellingProducts()
    {

        // STEP 1: BEST SELLING PRODUCTS
        $bestSelling = Product::with('category:id,name')
            ->select(
                'products.id',
                'products.name',
                'products.price',
                'products.stock',
                'products.image',
                'products.category_id',
                DB::raw('SUM(order_items.quantity) as total_sold')
            )
            ->join('order_items', 'order_items.product_id', '=', 'products.id')
            ->join('orders', 'orders.id', '=', 'order_items.order_id')
            ->where('orders.order_status', 'confirmed')
            ->groupBy(
                'products.id',
                'products.name',
                'products.price',
                'products.stock',
                'products.image',
                'products.category_id'
            )
            ->orderByDesc('total_sold')
            ->limit(8)
            ->get();


        // STEP 2: AGAR 8 SE KAM HAIN
        if ($bestSelling->count() < 8) {

            $remaining = 8 - $bestSelling->count();

            // Already used product IDs
            $excludeIds = $bestSelling->pluck('id')->toArray();

            // Already used categories (best selling )
            $usedCategoryIds = $bestSelling->pluck('category_id')->unique()->toArray();

            $randomProducts = collect();


            // STEP 3: NEW CATEGORIES ONLY
            $availableCategoryIds = Product::whereNotIn('id', $excludeIds)
                ->whereNotIn('category_id', $usedCategoryIds)
                ->pluck('category_id')
                ->unique()
                ->shuffle();


            // STEP 4: HAR CATEGORY SE SIRF 1 PRODUT
            foreach ($availableCategoryIds as $categoryId) {

                if ($randomProducts->count() >= $remaining) {
                    break;
                }

                $product = Product::with('category:id,name')
                    ->select('id', 'name', 'price', 'stock', 'image', 'category_id')
                    ->where('category_id', $categoryId)
                    ->whereNotIn('id', $excludeIds)
                    ->inRandomOrder()
                    ->first();

                if ($product) {
                    $randomProducts->push($product);
                    $excludeIds[] = $product->id;
                    $usedCategoryIds[] = $categoryId; // 🔒 category lock
                }
            }


            // STEP 5: FALLBACK ( KAM PAD JAYE)
            $stillNeeded = 8 - ($bestSelling->count() + $randomProducts->count());

            if ($stillNeeded > 0) {
                $fallbackProducts = Product::with('category:id,name')
                    ->select('id', 'name', 'price', 'stock', 'image', 'category_id')
                    ->whereNotIn('id', $excludeIds)
                    ->inRandomOrder()
                    ->limit($stillNeeded)
                    ->get();

                $randomProducts = $randomProducts->merge($fallbackProducts);
            }


            // STEP 6: MERGE FINAL LIST
            $bestSelling = $bestSelling->merge($randomProducts);
        }


        // FINAL RESPONSE
        return response()->json([
            'status' => true,
            'flag' => 1,
            'total' => $bestSelling->count(),
            'data' => $bestSelling
        ]);
    }

    // CREATE PRODUCT
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:512',
        ]);

        $imagePath = null;

        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('products', 'public');
        }

        $product = Product::create([
            'category_id' => $request->category_id,
            'name' => $request->name,
            'description' => $request->description,
            'price' => $request->price,
            'stock' => $request->stock,
            'image' => $imagePath,
        ]);

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Product created successfully',
            'data' => $product
        ], 201);
    }

    // SINGLE PRODUCT
    public function show($id)
    {
        $product = Product::with('category:id,name')
            ->select('id', 'category_id', 'name', 'price', 'stock', 'description', 'image')
            ->findOrFail($id);

        return response()->json([
            'status' => true,
            'flag' => 1,
            'product' => $product
        ]);
    }

    public function edit($id)
    {
        $product = Product::with('category')->findOrFail($id);
        $categories = Category::select('id', 'name')->get();

        return view('adddata.editproduct', compact('product', 'categories'));
    }

    // UPDATE PRODUCT 
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $product->name = $request->name;
        $product->price = $request->price;
        $product->stock = $request->stock;

        if ($request->remove_image == 1 && $product->getRawOriginal('image')) {
            Storage::disk('public')->delete($product->getRawOriginal('image'));
            $product->image = null;
        }

        if ($request->hasFile('image')) {
            if ($product->getRawOriginal('image')) {
                Storage::disk('public')->delete($product->getRawOriginal('image'));
            }

            $image = $request->file('image');
            $filename = uniqid('product_') . '.' . $image->extension();
            $path = $image->storeAs('products', $filename, 'public');

            $product->image = $path;
        }

        $product->save();
        return back()->with('success', 'Product updated');

    }

    // DELETE PRODUCT
    public function destroy($id)
    {
        $product = Product::findOrFail($id);

        $image = $product->getRawOriginal('image');
        if ($image && Storage::disk('public')->exists($image)) {
            Storage::disk('public')->delete($image);
        }

        $product->delete();

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Product deleted successfully'
        ]);
    }

    // PRODUCTS BY CATEGORY
    public function byCategory($category_id)
    {
        $products = Product::where('category_id', $category_id)->get();

        return response()->json([
            'status' => true,
            'flag' => 1,
            'data' => $products
        ]);
    }

    // SEARCH PRODUCTS
    public function search(Request $request)
    {
        $keyword = trim($request->query('q'));

        if (empty($keyword)) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Search keyword is required'
            ], 400);
        }

        $keyword = strtolower($keyword);

        $products = Product::with('category:id,name')
            ->where(function ($query) use ($keyword) {
                $query->whereRaw('LOWER(name) LIKE ?', ["{$keyword}%"])
                    ->orWhereRaw('LOWER(description) LIKE ?', ["{$keyword}%"])
                    ->orWhereHas('category', function ($q) use ($keyword) {
                        $q->whereRaw('LOWER(name) LIKE ?', ["{$keyword}%"]);
                    });
            })
            ->get();

        return response()->json([
            'status' => true,
            'flag' => 1,
            'total' => $products->count(),
            'data' => $products
        ]);
    }

    // ADMIN SEARCH
    public function adminsearch(Request $request)
    {
        $keyword = trim($request->query('q'));

        if (empty($keyword)) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Search keyword is required'
            ], 400);
        }

        $keyword = strtolower($keyword);

        $products = Product::with('category:id,name')
            ->where(function ($query) use ($keyword) {
                $query->whereRaw('LOWER(name) LIKE ?', ["{$keyword}%"])
                    ->orWhereRaw('LOWER(description) LIKE ?', ["{$keyword}%"])
                    ->orWhereHas('category', function ($q) use ($keyword) {
                        $q->whereRaw('LOWER(name) LIKE ?', ["{$keyword}%"]);
                    });
            })
            ->get();

        return response()->json([
            'status' => true,
            'flag' => 1,
            'total' => $products->count(),
            'data' => $products
        ]);
    }




    public function orderByIdorderdetails($id)
    {
        $order = Order::with('orderItems')
            ->where('id', $id)
            ->first();

        if (!$order) {
            return response()->json([
                'flag' => 0,
                'message' => 'Order not found'
            ], 404);
        }

        return response()->json([
            'flag' => 1,
            'data' => $order
        ], 200);
    }
}
