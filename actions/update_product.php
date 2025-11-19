<?php
include '../db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $id = $_POST["id"];
    $name = trim($_POST["name"]);
    $description = trim($_POST["description"]);
    $price = $_POST["price"];
    $stock = $_POST["stock"];

   
    if (empty($name) || empty($description) || $price <= 0 || $stock < 0) {
        die("error");
    }

  
    $stmt = $conn->prepare("UPDATE products SET name=?, description=?, price=?, stock=? WHERE id=?");
    $stmt->bind_param("ssdii", $name, $description, $price, $stock, $id);

    if ($stmt->execute()) {
        header("Location: ../views/products.php");
        exit();
    } else {
        die("error");
    }
}
?>
