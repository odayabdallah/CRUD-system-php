<?php
include '../db.php';


$result = $conn->query("SELECT * FROM products");
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gradient-to-r from-blue-500 to-indigo-600 flex justify-center items-center min-h-screen p-6">

    <div class="bg-white p-8 rounded-xl shadow-xl w-full max-w-5xl">
        <h2 class="text-3xl font-bold text-gray-800 mb-6 text-center">🛍️ Product List</h2>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse shadow-lg">
                <thead>
                    <tr class="bg-blue-600 text-white text-lg">
                        <th class="px-6 py-4 text-left">Product Name</th>
                        <th class="px-6 py-4 text-left">Price ($)</th>
                        <th class="px-6 py-4 text-left">Stock</th>
                        <th class="px-6 py-4 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-300">
                    <?php while ($row = $result->fetch_assoc()) { ?>
                        <tr class="hover:bg-gray-100">
                            <td class="px-6 py-4"><?= htmlspecialchars($row['name']) ?></td>
                            <td class="px-6 py-4"><?= number_format($row['price'], 2) ?> $</td>
                            <td class="px-6 py-4"><?= $row['stock'] ?></td>
                            <td class="px-6 py-4 flex justify-center space-x-4">
                                <a href="update.php?id=<?= $row['id'] ?>" class="text-blue-600 font-semibold hover:underline">✏️ Edit</a>
                                <a href="../actions/delete_product.php?id=<?= $row['id'] ?>" class="text-red-600 font-semibold hover:underline" onclick="return confirm('Are you sure you want to delete this product?')">🗑️ Delete</a>
                            </td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

        <div class="text-center mt-8">
            <a href="../index.php" class="bg-blue-600 text-white py-3 px-6 rounded-lg text-lg font-semibold hover:bg-blue-700 transition">
                ⬅ Back to Home
            </a>
        </div>
    </div>

</body>
</html>
