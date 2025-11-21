<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource for buyers.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $products = Product::with('seller')->get();
        return view('products.index', compact('products'));
    }

    /**
     * Display a listing of the resource for sellers.
     *
     * @return \Illuminate\View\View
     */
    public function indexForSeller()
    {
        $products = Product::where('seller_id', auth('seller')->id())->get();
        return view('products.seller_index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('products.create');
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        $product = new Product();
        $product->seller_id = Auth::guard('seller')->id();
        $product->name = $request->name;
        $product->description = $request->description;
        $product->price = $request->price;
        $product->stock_quantity = $request->stock_quantity;
        $product->save();

        return redirect()->route('seller.products.index')->with('success', 'Product created successfully.');
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\View\View
     */
    public function show(Product $product)
    {
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\View\View
     */
    public function edit(Product $product)
    {
        // Only allow seller to edit their own products
        if (Auth::guard('seller')->check() && $product->seller_id !== Auth::guard('seller')->id()) {
            abort(403, 'Unauthorized to edit this product.');
        }

        return view('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\RedirectResponse
     */
    public function update(Request $request, Product $product)
    {
        // Only allow seller to update their own products
        if (Auth::guard('seller')->check() && $product->seller_id !== Auth::guard('seller')->id()) {
            abort(403, 'Unauthorized to update this product.');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock_quantity' => 'required|integer|min:0',
        ]);

        $product->update($request->only(['name', 'description', 'price', 'stock_quantity']));

        return redirect()->route('seller.products.index')->with('success', 'Product updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Product  $product
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Product $product)
    {
        // Only allow admin or seller to delete products
        if (Auth::check() && Auth::user()->role === 'admin') {
            // Admin can delete any product
        } elseif (Auth::guard('seller')->check() && $product->seller_id !== Auth::guard('seller')->id()) {
            // Seller can only delete their own products
            abort(403, 'Unauthorized to delete this product.');
        } elseif (!Auth::check() && !Auth::guard('seller')->check()) {
            abort(403, 'Unauthorized to delete this product.');
        }

        $product->delete();

        // Determine the appropriate redirect route based on the current user's context
        if (Auth::check() && Auth::user()->role === 'admin') {
            $redirectRoute = 'admin.products.index';
        } elseif (Auth::guard('seller')->check()) {
            $redirectRoute = 'seller.products.index';
        } else {
            // Default to products index if neither admin nor seller is authenticated
            $redirectRoute = 'buyer.products.index';
        }

        return redirect()->route($redirectRoute)->with('success', 'Product deleted successfully.');
    }
}
