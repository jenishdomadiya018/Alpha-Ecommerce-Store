<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Activity;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Get all visible categories
    public function index()
    {
        $categories = Category::where('visible', 1)->get();

        return response()->json([
            'status' => true,
            'flag' => 1,
            'data' => $categories
        ]);
    }

    // Create category
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:categories,name',
            'visible' => 'nullable|boolean',
        ]);

        $category = Category::create([
            'name' => $request->name,
            'visible' => $request->visible ?? 1,
        ]);

        // Activity Insert
        Activity::create([
            'title' => 'New Category Added',
            'description' => $category->name,
            'type' => 'add'
        ]);

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Category created successfully',
            'data' => $category
        ], 201);
    }

    // Single category
    public function show($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Category not found'
            ], 404);
        }

        return response()->json([
            'status' => true,
            'flag' => 1,
            'data' => $category
        ]);
    }

    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('adddata.editcategory', compact('category'));
    }

    // Update category
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'visible' => 'required|boolean',
        ]);

        $category = Category::findOrFail($id);
        $category->name = $request->name;
        $category->visible = $request->visible;
        $category->save();

        //Activity Insert
        Activity::create([
            'title' => 'Category Updated',
            'description' => $category->name . ' category updated',
            'type' => 'update'
        ]);

        return redirect()->route('manage-category')
            ->with('success', 'Category updated successfully');
    }

    // Delete category
    public function destroy($id)
    {
        $category = Category::find($id);

        if (!$category) {
            return response()->json([
                'status' => false,
                'flag' => 0,
                'message' => 'Category not found'
            ], 404);
        }

        //Activity Insert BEFORE delete
        Activity::create([
            'title' => 'Category Removed',
            'description' => $category->name . ' category removed',
            'type' => 'remove'
        ]);

        $category->delete();

        return response()->json([
            'status' => true,
            'flag' => 1,
            'message' => 'Category deleted successfully'
        ]);
    }
}
