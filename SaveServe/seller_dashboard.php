<?php
session_start();
include "config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "seller") {
    header("Location: login.php");
    exit();
}

$seller_id = (int) $_SESSION["user_id"];
$seller_name = $_SESSION["name"];

// Total products
$stmt = mysqli_prepare($conn,
    "SELECT COUNT(*) AS total FROM products WHERE seller_id = ? AND quantity > 0");
mysqli_stmt_bind_param($stmt, "i", $seller_id);
mysqli_stmt_execute($stmt);
$total_products = mysqli_fetch_assoc(
    mysqli_stmt_get_result($stmt)
)["total"];

// Total orders containing this seller's products
$stmt = mysqli_prepare($conn,
    "SELECT COUNT(DISTINCT o.id) AS total
     FROM orders o
     JOIN order_items oi ON o.id = oi.order_id
     JOIN products p ON oi.product_id = p.id
     WHERE p.seller_id = ?");
mysqli_stmt_bind_param($stmt, "i", $seller_id);
mysqli_stmt_execute($stmt);
$total_orders = mysqli_fetch_assoc(
    mysqli_stmt_get_result($stmt)
)["total"];

// Pending orders
$stmt = mysqli_prepare($conn,
    "SELECT COUNT(DISTINCT o.id) AS total
     FROM orders o
     JOIN order_items oi ON o.id = oi.order_id
     JOIN products p ON oi.product_id = p.id
     WHERE p.seller_id = ? AND o.order_status = 'Pending'");
mysqli_stmt_bind_param($stmt, "i", $seller_id);
mysqli_stmt_execute($stmt);
$pending_orders = mysqli_fetch_assoc(
    mysqli_stmt_get_result($stmt)
)["total"];
?>

<!DOCTYPE html>
<html>
<head>
    <title>Seller Dashboard - SaveServe</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e2f3e8;
            margin: 0;
        }

        header {
            background: #176b45;
            color: white;
            padding: 22px;
            text-align: center;
        }

        .container {
            max-width: 1000px;
            margin: 30px auto;
            padding: 20px;
        }

        .cards {
            display: flex;
            flex-wrap: wrap;
            gap: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            flex: 1;
            min-width: 180px;
            text-align: center;
            box-shadow: 0 3px 12px #0001;
        }

        .card h2 {
            color: #176b45;
            font-size: 30px;
        }

        .menu {
            background: white;
            padding: 25px;
            margin-top: 25px;
            border-radius: 12px;
        }

        .menu a {
            display: block;
            background: #176b45;
            color: white;
            text-decoration: none;
            padding: 15px;
            margin: 12px 0;
            border-radius: 7px;
            text-align: center;
        }

        .menu a:hover {
            background: #105535;
        }
    </style>
</head>

<body>
    <a href="logout.php"
   style="float:right; background:#c43d42; color:white;
   padding:10px 20px; border-radius:8px;
   text-decoration:none; font-weight:bold; margin:15px;">
   🚪 Logout
</a>

<header>
    <h1>SaveServe 🌱</h1>
    <h2>Seller Dashboard</h2>
    <p>Welcome, <?php echo htmlspecialchars($seller_name); ?>!</p>
</header>

<div class="container">

    <h2>Your Store Overview</h2>

    <div class="cards">

        <div class="card">
            <h3>My Products</h3>
            <h2><?php echo $total_products; ?></h2>
        </div>

        <div class="card">
            <h3>Total Orders</h3>
            <h2><?php echo $total_orders; ?></h2>
        </div>

        <div class="card">
            <h3>Pending Orders</h3>
            <h2><?php echo $pending_orders; ?></h2>
        </div>

    </div>

    <div class="menu">
        <h2>Manage Your Store</h2>

        <a href="add_product.php">➕ Add New Product</a>

        <a href="my_products.php">📦 My Products</a>
        <a href="manage_orders.php">📋 Manage Orders</a>

        <a href="products.php">🛍️ View Marketplace</a>

        <a href="profile.php">👤 My Profile</a>

    </div>

</div>

</body>
</html>