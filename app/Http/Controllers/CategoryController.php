<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category; // <-- Add this

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        // If AJAX request → return JSON
        if ($request->ajax()) {
            return response()->json(Category::all());
        }

        // Otherwise return blade view
        $categories = Category::all();
        // return view('categories.index', compact('categories'));
    }


    public function category() {
        $categories = Category::all();
    return view('category', compact('categories')); // your view here
    }

    public function store(Request $request)
    {
    $request->validate([
        'name' => 'required|unique:categories,name',
        'status' => 'required|in:0,1'
    ]);

    Category::updateOrCreate(
        ['id' => $request->id],
        ['name' => $request->name, 'status' => $request->status]
    );


    return response()->json(['success' => true, 'message' => 'Category added successfully!']);
}

    public function show($id)
    {
        return response()->json(Category::findOrFail($id)); // ✅ for edit
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|unique:categories,name,' . $id
        ]);

        $category = Category::findOrFail($id);
        $category->update(['name' => $request->name]);

        return response()->json($category);
    }

    public function destroy($id)
    {
        Category::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }
}
