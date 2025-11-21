<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $product->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-green-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Product Details</h1>
            <div>
                <a href="{{ route('buyer.dashboard') }}" class="mr-4">Dashboard</a>
                <a href="{{ route('buyer.products.index') }}" class="mr-4">All Products</a>
                <a href="{{ route('cart.index') }}" class="mr-4">Cart</a>
                <form method="POST" action="{{ route('buyer.logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mx-auto py-8">
        <div class="max-w-4xl mx-auto bg-white rounded-lg shadow-md p-6">
            <div class="flex flex-col md:flex-row">
                <div class="md:w-1/2 mb-6 md:mb-0 md:pr-6">
                    <div class="bg-gray-200 border-2 border-dashed rounded-xl w-full h-64 flex items-center justify-center">
                        Product Image
                    </div>
                </div>
                
                <div class="md:w-1/2">
                    <h1 class="text-3xl font-bold text-gray-800">{{ $product->name }}</h1>
                    <p class="text-gray-600 mt-2">By: {{ $product->seller->name }}</p>
                    
                    <div class="mt-4">
                        <p class="text-2xl font-bold text-green-600">Rp {{ number_format($product->price, 2) }}</p>
                        <p class="text-sm text-gray-500 mt-1">Stock: {{ $product->stock_quantity }} available</p>
                    </div>
                    
                    <div class="mt-6">
                        <h2 class="text-lg font-semibold text-gray-700">Description</h2>
                        <p class="text-gray-600 mt-2">{{ $product->description }}</p>
                    </div>
                    
                    <div class="mt-6">
                        <form method="POST" action="{{ route('cart.add') }}" class="flex items-center">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <label for="quantity" class="mr-3">Quantity:</label>
                            <input 
                                type="number" 
                                name="quantity" 
                                id="quantity" 
                                value="1" 
                                min="1" 
                                max="{{ $product->stock_quantity }}" 
                                class="border rounded py-2 px-3 w-24 mr-3"
                            >
                            <button 
                                type="submit" 
                                class="bg-green-500 hover:bg-green-700 text-white py-2 px-4 rounded"
                                {{ $product->stock_quantity <= 0 ? 'disabled' : '' }}
                            >
                                Add to Cart
                            </button>
                        </form>
                        
                        @if($product->stock_quantity <= 0)
                            <p class="text-red-500 mt-2">Out of stock</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>