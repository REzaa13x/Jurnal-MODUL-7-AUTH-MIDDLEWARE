<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Products</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-green-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Product Catalog</h1>
            <div>
                <a href="{{ route('buyer.dashboard') }}" class="mr-4">Dashboard</a>
                <a href="{{ route('cart.index') }}" class="mr-4">Cart</a>
                <form method="POST" action="{{ route('buyer.logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mx-auto py-8">
        <h2 class="text-2xl font-bold mb-6">All Products</h2>
        
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($products as $product)
                <div class="bg-white rounded-lg shadow-md overflow-hidden">
                    <div class="p-4">
                        <h3 class="text-lg font-semibold">{{ $product->name }}</h3>
                        <p class="text-gray-600 text-sm mb-2">By: {{ $product->seller->name }}</p>
                        <p class="text-gray-700 mb-3">{{ $product->description }}</p>
                        <p class="text-xl font-bold text-green-600">Rp {{ number_format($product->price, 2) }}</p>
                        <p class="text-sm text-gray-500 mb-4">Stock: {{ $product->stock_quantity }}</p>
                        
                        <form method="POST" action="{{ route('cart.add') }}" class="inline">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                            <input type="number" name="quantity" value="1" min="1" max="{{ $product->stock_quantity }}" class="w-16 border rounded py-1 px-2 mr-2">
                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white py-1 px-3 rounded">Add to Cart</button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>
        
        @if($products->isEmpty())
            <div class="text-center py-8">
                <p class="text-gray-500">No products available.</p>
            </div>
        @endif
    </div>
</body>
</html>