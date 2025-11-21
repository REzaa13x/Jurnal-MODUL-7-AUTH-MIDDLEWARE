<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    /**
     * Display the cart items for the authenticated buyer.
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        $cartItems = Cart::where('buyer_id', Auth::guard('buyer')->id())
                        ->with('product')
                        ->get();

        return view('cart.index', compact('cartItems'));
    }

    /**
     * Add a product to the cart.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($request->product_id);

        // Check if the requested quantity is available
        if ($request->quantity > $product->stock_quantity) {
            return redirect()->back()->with('error', 'Requested quantity exceeds available stock.');
        }

        $cartItem = Cart::updateOrCreate(
            [
                'buyer_id' => Auth::guard('buyer')->id(),
                'product_id' => $request->product_id,
            ],
            [
                'quantity' => $request->quantity,
            ]
        );

        return redirect()->route('cart.index')->with('success', 'Product added to cart successfully.');
    }
}
