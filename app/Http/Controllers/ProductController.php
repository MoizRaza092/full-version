<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\SubCategory;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $title = "All products";
        $description = "List of all products";
        $products = Product::with(['category', 'subcategory'])->latest()->paginate(10);
        return view('admin.products.index', compact('title', 'description', 'products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $title = "Create Product";
        $description = "Create a new product";
        $categories = Category::all();
        // Assuming SubCategory exists and has a relationship or just fetching all for now.
        // If dependent dropdown is needed, it requires JS. For now, we load all.
        $subCategories = SubCategory::all(); 
        return view('admin.products.create', compact('title', 'description', 'categories', 'subCategories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'required|exists:sub_categories,id',
            'name' => 'required|string|max:255|min:3',
            'slug' => 'required|string|max:255|min:3|unique:products,slug',
            'sku' => 'required|string|max:255|min:3|unique:products,sku',
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock' => 'required|integer|min:0',
            'short_description' => 'nullable|string',
            'long_description' => 'nullable|string',
            'status' => 'required|boolean',
            'featured' => 'required|boolean',
        ]);

        Product::create($validated);

        return redirect()->route('getallproducts')->with('success', 'Product created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $slug)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $slug)
    {
        $title = "Edit Product";
        $description = "Edit product details";
        $product = Product::where('slug', $slug)->firstOrFail();
        $categories = Category::all();
        $subCategories = SubCategory::all();
        
        return view('admin.products.edit', compact('title', 'description', 'product', 'categories', 'subCategories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();

        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'sub_category_id' => 'required|exists:sub_categories,id',
            'name' => 'required|string|max:255|min:3',
            'slug' => 'required|string|max:255|min:3|unique:products,slug,' . $product->id,
            'sku' => 'required|string|max:255|min:3|unique:products,sku,' . $product->id,
            'price' => 'required|numeric|min:0',
            'discount_price' => 'nullable|numeric|min:0|lt:price',
            'stock' => 'required|integer|min:0',
            'short_description' => 'nullable|string',
            'long_description' => 'nullable|string',
            'status' => 'required|boolean',
            'featured' => 'required|boolean',
        ]);

        $product->update($validated);

        return redirect()->route('getallproducts')->with('success', 'Product updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $slug)
    {
        $product = Product::where('slug', $slug)->firstOrFail();
        $product->delete();

        return redirect()->route('getallproducts')->with('success', 'Product deleted successfully');
    }
}
