<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <nav class="bg-red-600 text-white p-4">
        <div class="container mx-auto flex justify-between items-center">
            <h1 class="text-xl font-bold">Admin Dashboard</h1>
            <div>
                <a href="{{ route('admin.products.index') }}" class="mr-4">Manage Products</a>
                <form method="POST" action="{{ route('admin.logout') }}" class="inline">
                    @csrf
                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mx-auto py-8">
        <div class="bg-white p-6 rounded-lg shadow-md">
            <h2 class="text-2xl font-bold mb-4">Admin Dashboard</h2>
            <p class="mb-4">You have administrative privileges to manage the system.</p>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="bg-red-100 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold">Total Products</h3>
                    <p class="text-3xl">{{ \App\Models\Product::count() }}</p>
                    <a href="{{ route('admin.products.index') }}" class="text-red-600 hover:underline">Manage Products</a>
                </div>
                
                <div class="bg-blue-100 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold">Total Sellers</h3>
                    <p class="text-3xl">{{ \App\Models\Seller::count() }}</p>
                    <a href="#" class="text-blue-600 hover:underline">View Sellers</a>
                </div>
                
                <div class="bg-green-100 p-4 rounded-lg">
                    <h3 class="text-lg font-semibold">Total Buyers</h3>
                    <p class="text-3xl">{{ \App\Models\Buyer::count() }}</p>
                    <a href="#" class="text-green-600 hover:underline">View Buyers</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>