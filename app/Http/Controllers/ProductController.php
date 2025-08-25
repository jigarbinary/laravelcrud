<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;

class ProductController extends Controller
{
    // Show all products (Blade + API)
    public function index()
{
    // only products that belong to active categories
    $products = Product::with('category')
        ->whereHas('category', function ($query) {
            $query->where('status', 1); // ✅ only active
        })
        ->get();

    // only active categories for dropdown
    $categories = Category::where('status', 1)->get();

    if (request()->ajax()) {
        return response()->json($products);
    }

    return view('index', compact('products', 'categories'));
}


    // Show single product
    public function show($id)
    {
        return Product::with('category')->findOrFail($id);
   }

    // Store new product
    public function store(Request $request)
    {
        $request->validate([
            'name'        => 'required',
            'sku'         => 'required|unique:products,sku',
            'price'       => 'required|numeric',
            'category_id' => 'required|exists:categories,id'
        ]);

        $product = new Product();
        $this->saveProduct($product, $request);

        return response()->json([
            'success' => true,
            'message' => 'Product created successfully!',
            'product' => $product->load('category')
        ]);
    }

    public function loadProducts()
{
    $products = Product::with('category')
        ->whereHas('category', function ($query) {
            $query->where('status', 1); // ✅ only active categories
        })
        ->get();

    return response()->json($products);
}


    // Update product
    public function update(Request $request, $id)
    {
        $product = Product::findOrFail($id);

        $request->validate([
            'name'        => 'required|unique:products,name,' . $id,
            'category_id' => 'required|exists:categories,id',
        ]);

        $this->saveProduct($product, $request);

        return response()->json([
            'success' => true,
            'message' => 'Product updated successfully!',
            'product' => $product->load('category')
        ]);
    }

    // Delete product
    public function destroy($id)
    {
        Product::findOrFail($id)->delete();
        return response()->json(['success' => true]);
    }

    // Common save function
    private function saveProduct(Product $product, Request $request)
    {
        $product->category_id = $request->category_id;
        $product->name        = $request->name;
        $product->sku         = $request->sku;
        $product->description = $request->description;
        $product->price       = $request->price;

        // Handle image upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            $product->image = $path;
        }

        $product->save();
    }
}
