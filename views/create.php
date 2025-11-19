<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-500 to-indigo-600 flex justify-center items-center min-h-screen p-6">

    <div class="bg-white p-10 rounded-xl shadow-2xl w-full max-w-3xl">
        <h2 class="text-4xl font-bold text-gray-800 mb-8 text-center">🛍️ Add New Product</h2>
        
        <form action="../actions/create_product.php" method="POST" class="space-y-6">
            <div>
                <label class="block text-gray-700 text-lg font-medium">Product Name</label>
                <input type="text" name="name" placeholder="Enter product name" class="w-full mt-2 p-4 border border-gray-300 rounded-lg text-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
            </div>

            <div>
                <label class="block text-gray-700 text-lg font-medium">Description</label>
                <textarea name="description" placeholder="Enter product description" class="w-full mt-2 p-4 border border-gray-300 rounded-lg text-lg focus:ring-2 focus:ring-blue-500 focus:outline-none h-32 resize-none" required></textarea>
            </div>

            <div class="grid grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 text-lg font-medium">Price ($)</label>
                    <input type="number" name="price" step="0.01" placeholder="0.00" class="w-full mt-2 p-4 border border-gray-300 rounded-lg text-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                </div>
                
                <div>
                    <label class="block text-gray-700 text-lg font-medium">Stock</label>
                    <input type="number" name="stock" placeholder="Quantity" class="w-full mt-2 p-4 border border-gray-300 rounded-lg text-lg focus:ring-2 focus:ring-blue-500 focus:outline-none" required>
                </div>
            </div>

            <button type="submit" class="w-full bg-blue-600 text-white py-4 px-6 rounded-lg text-xl font-semibold hover:bg-blue-700 transition">
                ➕ Add Product
            </button>
        </form>

        <div class="text-center mt-8">
            <a href="../index.php" class="text-blue-500 text-lg font-medium hover:underline">⬅ Back to Home</a>
        </div>
    </div>

</body>
</html>
