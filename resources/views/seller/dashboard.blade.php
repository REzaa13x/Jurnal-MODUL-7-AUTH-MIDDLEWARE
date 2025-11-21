<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Seller Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-blue-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Seller Dashboard</h1>
            <div>
                <a href="{{ route('seller.products.index') }}" class="mr-4">My Products</a>
                <a href="{{ route('seller.products.create') }}" class="mr-4">Add Product</a>
                <form method="POST" action="{{ route('seller.logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mx-auto py-8">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-2xl font-bold mb-4">Welcome, Seller!</h2>
            <p class="mb-4">You can manage your products here.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-blue-100 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold">Products</h3>
                    <p class="text-3xl">{{ auth('seller')->user()->products->count() }}</p>
                    <a href="{{ route('seller.products.index') }}" class="text-blue-600 hover:underline">View All</a>
                </div>
                
                <div class="bg-green-100 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold">Total Sales</h3>
                    <p class="text-3xl">0</p>
                    <a href="#" class="text-green-600 hover:underline">View Details</a>
                </div>
                
                <div class="bg-yellow-100 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold">Pending Orders</h3>
                    <p class="text-3xl">0</p>
                    <a href="#" class="text-yellow-600 hover:underline">View Details</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>