<?php
session_start();
include "config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "seller") {
    header("Location: login.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: manage_orders.php");
    exit();
}

$seller_id = (int)$_SESSION["user_id"];
$order_id = $_POST["order_id"] ?? "";
$status = $_POST["order_status"] ?? "";

$allowed_statuses = [
    "Pending",
    "Confirmed",
    "Packed",
    "Shipped",
    "Out for Delivery",
    "Delivered",
    "Completed",
    "Cancelled"
];

if (!ctype_digit((string)$order_id) ||
    !in_array($status, $allowed_statuses, true)) {
    die("Invalid order or status.");
}

$order_id = (int)$order_id;

// Get customer details and verify seller ownership
$check = mysqli_prepare($conn,
    "SELECT o.customer_id, u.phone
     FROM orders o
     JOIN users u ON o.customer_id = u.id
     JOIN order_items oi ON o.id = oi.order_id
     JOIN products p ON oi.product_id = p.id
     WHERE o.id = ? AND p.seller_id = ?
     LIMIT 1"
);

mysqli_stmt_bind_param($check, "ii", $order_id, $seller_id);
mysqli_stmt_execute($check);

$result = mysqli_stmt_get_result($check);
$customer = mysqli_fetch_assoc($result);
mysqli_stmt_close($check);

if (!$customer) {
    die("You cannot update this order.");
}

// Update order status
$update = mysqli_prepare($conn,
    "UPDATE orders SET order_status = ? WHERE id = ?"
);

mysqli_stmt_bind_param($update, "si", $status, $order_id);

if (!mysqli_stmt_execute($update)) {
    die("Unable to update order status.");
}

mysqli_stmt_close($update);

// Create demo SMS notification
$phone = $customer["phone"] ?? "";

$message = "SaveServe: Your order #$order_id status is now $status. Thank you for shopping with us!";

$notification = mysqli_prepare($conn,
    "INSERT INTO notifications (user_id, order_id, phone, message)
     VALUES (?, ?, ?, ?)"
);

mysqli_stmt_bind_param(
    $notification,
    "iiss",
    $customer["customer_id"],
    $order_id,
    $phone,
    $message
);

mysqli_stmt_execute($notification);
mysqli_stmt_close($notification);

header("Location: manage_orders.php");
exit();
?>