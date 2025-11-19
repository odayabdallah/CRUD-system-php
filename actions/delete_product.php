<?php
include '../db.php';

if (isset($_GET["id"])) {
    $id = $_GET["id"];

   
    $stmt = $conn->prepare("DELETE FROM products WHERE id = ?");
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        header("Location: ../views/products.php");
        exit();

    }
}
?>
