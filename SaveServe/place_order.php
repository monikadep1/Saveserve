<?php
session_start();
include "config/database.php";

if ($_SERVER["REQUEST_METHOD"] != "POST") {
    header("Location: cart.php");
    exit();
}

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "customer") {
    die("Please login as a customer.");
}

if (empty($_SESSION["cart"])) {
    die("Your cart is empty.");
}

$customer_id = $_SESSION["user_id"];

// Get customer delivery details
$stmt = mysqli_prepare($conn,
    "SELECT name, phone, address, city, pincode, landmark
     FROM users WHERE id = ?");

mysqli_stmt_bind_param($stmt, "i", $customer_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);
mysqli_stmt_close($stmt);

if (
    !$user ||
    empty($user["name"]) ||
    empty($user["phone"]) ||
    empty($user["address"]) ||
    empty($user["city"]) ||
    empty($user["pincode"])
) {
    die('Please complete your <a href="profile.php">profile</a> first.');
}

mysqli_begin_transaction($conn);

try {

    $total = 0;
    $items = [];

    // Check products and stock
    foreach ($_SESSION["cart"] as $id => $quantity) {

        $stmt = mysqli_prepare($conn,
            "SELECT id, discounted_price, quantity, expiry_date
             FROM products WHERE id = ? FOR UPDATE");

        mysqli_stmt_bind_param($stmt, "i", $id);
        mysqli_stmt_execute($stmt);

        $result = mysqli_stmt_get_result($stmt);
        $product = mysqli_fetch_assoc($result);
        mysqli_stmt_close($stmt);

        if (
            !$product ||
            $quantity > $product["quantity"] ||
            $product["quantity"] < 1 ||
            (!empty($product["expiry_date"]) &&
             $product["expiry_date"] < date("Y-m-d"))
        ) {
            throw new Exception("Product unavailable or insufficient stock.");
        }

        $price = $product["discounted_price"];
        $total += $price * $quantity;

        $items[] = [
            "id" => $id,
            "quantity" => $quantity,
            "price" => $price
        ];
    }

    // Save order with delivery details
    $stmt = mysqli_prepare($conn,
        "INSERT INTO orders
        (customer_id, total_amount, delivery_name,
         delivery_phone, delivery_address, delivery_city,
         delivery_pincode, delivery_landmark)
         VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    mysqli_stmt_bind_param(
        $stmt, "idssssss",
        $customer_id,
        $total,
        $user["name"],
        $user["phone"],
        $user["address"],
        $user["city"],
        $user["pincode"],
        $user["landmark"]
    );

    mysqli_stmt_execute($stmt);

    $order_id = mysqli_insert_id($conn);
    mysqli_stmt_close($stmt);

    // Save order items and reduce stock
    foreach ($items as $item) {

        $stmt = mysqli_prepare($conn,
            "INSERT INTO order_items
            (order_id, product_id, quantity, price)
            VALUES (?, ?, ?, ?)");

        mysqli_stmt_bind_param(
            $stmt, "iiid",
            $order_id,
            $item["id"],
            $item["quantity"],
            $item["price"]
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);

        $stmt = mysqli_prepare($conn,
            "UPDATE products
             SET quantity = quantity - ?
             WHERE id = ?");

        mysqli_stmt_bind_param(
            $stmt, "ii",
            $item["quantity"],
            $item["id"]
        );

        mysqli_stmt_execute($stmt);
        mysqli_stmt_close($stmt);
    }

    mysqli_commit($conn);

    unset($_SESSION["cart"]);

    echo "<h1>Order Placed Successfully! 🎉</h1>";
    echo "<p>Order ID: " . $order_id . "</p>";
    echo "<p>Delivery details saved successfully!</p>";
    echo '<a href="my_orders.php">View My Orders</a>';

} catch (Throwable $e) {

    mysqli_rollback($conn);

    echo "Order failed: " .
         htmlspecialchars($e->getMessage());
}
?>