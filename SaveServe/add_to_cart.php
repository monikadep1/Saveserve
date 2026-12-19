<?php
session_start();
include "config/database.php";

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    die("Invalid product.");
}

$id = (int) $_GET["id"];

$stmt = mysqli_prepare($conn,
    "SELECT id, quantity, expiry_date FROM products WHERE id = ?");

mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (!$product || $product["quantity"] < 1 ||
    (!empty($product["expiry_date"]) &&
     $product["expiry_date"] < date("Y-m-d"))) {
    die("This product is not available.");
}

$current = $_SESSION["cart"][$id] ?? 0;

if ($current >= $product["quantity"]) {
    die("You cannot add more than the available quantity.");
}

$_SESSION["cart"][$id] = $current + 1;

header("Location: cart.php");
exit();
?>