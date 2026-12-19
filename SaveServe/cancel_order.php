<?php
session_start();
include "config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "customer") {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: my_orders.php");
    exit();
}

$customer_id = (int)$_SESSION["user_id"];
$order_id = $_POST["order_id"] ?? "";

if (!ctype_digit((string)$order_id)) {
    die("Invalid order.");
}

$order_id = (int)$order_id;

mysqli_begin_transaction($conn);

try {

    // Check that the order belongs to this customer
    $stmt = mysqli_prepare($conn,
        "SELECT order_status FROM orders
         WHERE id = ? AND customer_id = ?
         FOR UPDATE"
    );

    mysqli_stmt_bind_param($stmt, "ii", $order_id, $customer_id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $order = mysqli_fetch_assoc($result);
    mysqli_stmt_close($stmt);

    if (!$order) {
        throw new Exception("Order not found.");
    }

    // Allow cancellation only before packing
    if (!in_array($order["order_status"], ["Pending", "Confirmed"], true)) {
        throw new Exception("This order can no longer be cancelled.");
    }

    // Restore product quantities to stock
    $stmt = mysqli_prepare($conn,
        "UPDATE products p
         JOIN order_items oi ON p.id = oi.product_id
         SET p.quantity = p.quantity + oi.quantity
         WHERE oi.order_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $order_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    // Mark order as cancelled
    $stmt = mysqli_prepare($conn,
        "UPDATE orders
         SET order_status = 'Cancelled'
         WHERE id = ? AND customer_id = ?"
    );

    mysqli_stmt_bind_param($stmt, "ii", $order_id, $customer_id);
    mysqli_stmt_execute($stmt);
    mysqli_stmt_close($stmt);

    mysqli_commit($conn);

    header("Location: my_orders.php");
    exit();

} catch (Exception $e) {

    mysqli_rollback($conn);
    die(htmlspecialchars($e->getMessage()));

}
?>