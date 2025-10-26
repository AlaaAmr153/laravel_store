<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = product::with('category')->get();

        // to show only active category in the sidebar
        $categories = Category::where('is_active', true)->get();

        return view('product.index', compact('products','categories'));
    }

    // filtration of product by category
     public function filterByCategory(Category $category)
    {
        $products = Product::with('category')
            ->where('category_id', $category->id)
            ->get();

        $categories = Category::where('is_active', true)->get(); // sidebar

        return view('product.index', compact('products', 'categories', 'category'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::all();
        return view('product.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'required|string',
            'price'          => 'required|numeric|min:0',
            'category_id'    => 'required|exists:categories,id',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'stock_quantity' => 'required|integer|min:0',
            'is_active'      => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $validated['image'] = $file->storeAs('products_images', $filename, 'public');
        }

        Product::create($validated);

        return redirect()->route('product.index')->with('success', 'Product created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(product $product)
    {
        $product->load('category', 'comments');

        return view('product.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(product $product)
    {
        $categories = Category::all();
        return view('product.edit', compact('product', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        $validated = $request->validate([
            'name'           => 'required|string|max:255',
            'description'    => 'required|string',
            'price'          => 'required|numeric|min:0',
            'category_id'    => 'required|exists:categories,id',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'stock_quantity' => 'required|integer|min:0',
            'is_active'      => 'boolean',
        ]);

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($product->image && \Storage::disk('public')->exists($product->image)) {
                \Storage::disk('public')->delete($product->image);
            }

            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName();
            $validated['image'] = $file->storeAs('products_images', $filename, 'public');
        }

        $product->update($validated);

        return redirect()->route('product.index')->with('success', 'Product updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(product $product)
    {
        $product->delete();
        return redirect()->back()->with('success', 'Comment deleted successfully!');
    }
}
