<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buyer Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-green-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Buyer Dashboard</h1>
            <div>
                <a href="{{ route('buyer.products.index') }}" class="mr-4">Browse Products</a>
                <a href="{{ route('buyer.cart.index') }}" class="mr-4">Cart</a>
                <form method="POST" action="{{ route('buyer.logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mx-auto py-8">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-2xl font-bold mb-4">Welcome, Buyer!</h2>
            <p class="mb-4">Browse products and add them to your cart.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-green-100 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold">Products</h3>
                    <p class="text-3xl">{{ \App\Models\Product::count() }}</p>
                    <a href="{{ route('buyer.products.index') }}" class="text-green-600 hover:underline">Browse Now</a>
                </div>
                
                <div class="bg-blue-100 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold">Cart Items</h3>
                    <p class="text-3xl">{{ auth('buyer')->user() ? auth('buyer')->user()->cartItems->count() : 0 }}</p>
                    <a href="{{ route('buyer.cart.index') }}" class="text-blue-600 hover:underline">View Cart</a>
                </div>
                
                <div class="bg-yellow-100 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold">Orders</h3>
                    <p class="text-3xl">0</p>
                    <a href="#" class="text-yellow-600 hover:underline">View Orders</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>