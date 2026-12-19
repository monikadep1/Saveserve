<?php
session_start();
include "config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "seller") {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: my_products.php");
    exit();
}

if (!isset($_POST["id"]) || !ctype_digit($_POST["id"])) {
    die("Invalid product.");
}

$seller_id = (int) $_SESSION["user_id"];
$product_id = (int) $_POST["id"];

// Check whether this product has previous orders
$stmt = mysqli_prepare($conn,
    "SELECT COUNT(*) AS total FROM order_items WHERE product_id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $product_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$order_data = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if ($order_data["total"] > 0) {

    // Keep order history safe; make product unavailable
    $stmt = mysqli_prepare($conn,
        "UPDATE products SET quantity = 0
         WHERE id = ? AND seller_id = ?"
    );

} else {

    // Delete product if it has no orders
    $stmt = mysqli_prepare($conn,
        "DELETE FROM products WHERE id = ? AND seller_id = ?"
    );
}

mysqli_stmt_bind_param($stmt, "ii", $product_id, $seller_id);

if (mysqli_stmt_execute($stmt)) {
    header("Location: my_products.php");
    exit();
} else {
    echo "Unable to remove this product.";
}

mysqli_stmt_close($stmt);
?>