<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-500 to-purple-500 min-h-screen flex justify-center items-center">

    <div class="bg-white shadow-lg rounded-lg p-8 max-w-md text-center">
        <h1 class="text-3xl font-extrabold text-gray-800 mb-6">📦 Product Management</h1>
        <p class="text-gray-500 mb-4">Manage your products efficiently</p>

        <div class="space-y-4">
            <a href="views/products.php" 
               class="block w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 rounded-lg shadow-md transition transform hover:scale-105">
                📋 View All Products
            </a>
            <a href="views/create.php" 
               class="block w-full bg-green-600 hover:bg-green-700 text-white font-semibold py-3 rounded-lg shadow-md transition transform hover:scale-105">
                ➕ Add New Product
            </a>
        </div>
    </div>

</body>
</html>
