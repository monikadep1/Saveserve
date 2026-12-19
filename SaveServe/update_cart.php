<?php
session_start();
include "config/database.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: cart.php");
    exit();
}

$id = filter_input(INPUT_POST, "id", FILTER_VALIDATE_INT);
$action = $_POST["action"] ?? "";

if (!$id || !isset($_SESSION["cart"][$id])) {
    header("Location: cart.php");
    exit();
}

if ($action == "plus") {

    $stmt = mysqli_prepare($conn,
        "SELECT quantity FROM products WHERE id = ?");

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if ($product && $_SESSION["cart"][$id] < $product["quantity"]) {
        $_SESSION["cart"][$id]++;
    }

} elseif ($action == "minus") {

    $_SESSION["cart"][$id]--;

    if ($_SESSION["cart"][$id] <= 0) {
        unset($_SESSION["cart"][$id]);
    }
}

header("Location: cart.php");
exit();
?>