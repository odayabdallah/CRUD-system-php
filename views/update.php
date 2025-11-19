<?php
include '../db.php';


if (!isset($_GET['id'])) {
    die(" Error: Product ID not specified!");
}

$id = $_GET['id'];


$stmt = $conn->prepare("SELECT * FROM products WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$product = $result->fetch_assoc();


if (!$product) {
    die(" Error: Product not found!");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Product</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-purple-500 to-indigo-600 flex justify-center items-center min-h-screen p-6">

    <div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-2xl">
        <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">✏️ Edit Product</h2>

        <form action="../actions/update_product.php" method="POST" class="space-y-4">
            <input type="hidden" name="id" value="<?= $product['id'] ?>">

            <div>
                <label class="block text-gray-700 font-semibold">Product Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($product['name']) ?>" class="w-full mt-1 p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required>
            </div>

            <div>
                <label class="block text-gray-700 font-semibold">Description</label>
                <textarea name="description" class="w-full mt-1 p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required><?= htmlspecialchars($product['description']) ?></textarea>
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-gray-700 font-semibold">Price ($)</label>
                    <input type="number" name="price" value="<?= $product['price'] ?>" step="0.01" class="w-full mt-1 p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                </div>

                <div>
                    <label class="block text-gray-700 font-semibold">Stock</label>
                    <input type="number" name="stock" value="<?= $product['stock'] ?>" class="w-full mt-1 p-3 border rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500" required>
                </div>
            </div>

            <button type="submit" class="w-full bg-purple-600 text-white py-3 px-6 rounded-lg text-lg font-semibold hover:bg-purple-700 transition">
                🔄 Update Product
            </button>
        </form>

        <div class="text-center mt-6">
            <a href="products.php" class="bg-gray-500 text-white py-3 px-6 rounded-lg text-lg font-semibold hover:bg-gray-700 transition">
                ⬅ Back to Products
            </a>
        </div>
    </div>

</body>
</html>
