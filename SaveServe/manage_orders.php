<?php
session_start();
include "config/database.php";

// Only sellers can access this page
if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "seller") {
    header("Location: login.php");
    exit();
}

$seller_id = (int) $_SESSION["user_id"];

// Get orders containing this seller's products
$stmt = mysqli_prepare($conn,
    "SELECT DISTINCT o.*
     FROM orders o
     JOIN order_items oi ON o.id = oi.order_id
     JOIN products p ON oi.product_id = p.id
     WHERE p.seller_id = ?
     ORDER BY o.order_date DESC"
);

mysqli_stmt_bind_param($stmt, "i", $seller_id);
mysqli_stmt_execute($stmt);
$orders = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Manage Orders - SaveServe</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f2f8f3;
            margin: 0;
            padding: 20px;
        }

        h1 {
            text-align: center;
            color: #176b45;
        }

        .order-card {
            background: white;
            max-width: 850px;
            margin: 25px auto;
            padding: 22px;
            border-radius: 14px;
            box-shadow: 0 3px 12px #00000015;
        }

        .order-card h2 {
            color: #176b45;
        }

        .details {
            background: #f4faf5;
            padding: 15px;
            border-radius: 10px;
            margin-top: 12px;
        }

        button {
            background: #176b45;
            color: white;
            padding: 10px 18px;
            border: none;
            border-radius: 7px;
            cursor: pointer;
        }

        select {
            padding: 9px;
            border-radius: 7px;
            margin: 8px;
        }

        .back {
            display: inline-block;
            background: #2876c7;
            color: white;
            padding: 10px 18px;
            text-decoration: none;
            border-radius: 7px;
        }
    </style>
</head>

<body>

<h1>📦 Manage Customer Orders</h1>
<?php if (isset($_GET["success"]) && $_GET["success"] == "delivery_assigned") { ?>

    <p style="background:#d4edda;
              color:#155724;
              padding:15px;
              text-align:center;
              border-radius:8px;
              font-weight:bold;">
        ✅ Delivery person assigned successfully!
    </p>

<?php } ?>

<p style="text-align:center;">
    <a class="back" href="seller_dashboard.php">← Back to Dashboard</a>
</p>

<?php if (mysqli_num_rows($orders) > 0) { ?>

    <?php while ($order = mysqli_fetch_assoc($orders)) { ?>

        <div class="order-card">

            <h2>Order #<?php echo (int)$order["id"]; ?></h2>

            <p>
                <strong>Order Date:</strong>
                <?php echo htmlspecialchars($order["order_date"]); ?>
            </p>

            <p>
                <strong>Total Amount:</strong>
                ₹<?php echo number_format((float)$order["total_amount"], 2); ?>
            </p>

            <p>
    <strong>Current Order Status:</strong>
    <?php echo htmlspecialchars($order["order_status"]); ?>
<?php if ($order["order_status"] != "Cancelled") { ?>

    <?php if (!empty($order["delivery_person_name"])) { ?>

        <a href="assign_delivery.php?order_id=<?php echo (int)$order['id']; ?>"
           style="display:inline-block;
           background:#e09b27;color:white;
           padding:10px 18px;border-radius:8px;
           text-decoration:none;font-weight:bold;
           margin:10px 0;">

            ✏️ Update Delivery Details

        </a>

    <?php } else { ?>

        <a href="assign_delivery.php?order_id=<?php echo (int)$order['id']; ?>"
           style="display:inline-block;
           background:#2876c7;color:white;
           padding:10px 18px;border-radius:8px;
           text-decoration:none;font-weight:bold;
           margin:10px 0;">

            🚚 Assign Delivery Person

        </a>

    <?php } ?>

<?php } else { ?>

    <p style="color:#c43d42; font-weight:bold;">
        ❌ Customer has cancelled this order.
    </p>

<?php } ?>
<?php if ($order["order_status"] != "Cancelled") { ?>

<form action="update_order_status.php" method="POST">

    <input type="hidden" name="order_id"
           value="<?php echo (int)$order['id']; ?>">

    <label><strong>Update Status:</strong></label>

    <select name="order_status" required>
        <option value="Pending">Pending</option>
        <option value="Confirmed">Confirmed</option>
        <option value="Packed">Packed</option>
        <option value="Shipped">Shipped</option>
        <option value="Out for Delivery">Out for Delivery</option>
        <option value="Delivered">Delivered</option>
        <option value="Completed">Completed</option>
        <option value="Cancelled">Cancelled</option>
    </select>

    <button type="submit">Update Status</button>

</form>
<?php } ?>
            <div class="details">
                <h3>🚚 Delivery Details</h3>

                <p><strong>Name:</strong>
                    <?php echo htmlspecialchars($order["delivery_name"] ?? "Not provided"); ?>
                </p>

                <p><strong>Phone:</strong>
                    <?php echo htmlspecialchars($order["delivery_phone"] ?? "Not provided"); ?>
                </p>

                <p><strong>Address:</strong>
                    <?php echo htmlspecialchars($order["delivery_address"] ?? "Not provided"); ?>
                </p>

                <p><strong>City:</strong>
                    <?php echo htmlspecialchars($order["delivery_city"] ?? "Not provided"); ?>
                </p>

                <p><strong>PIN Code:</strong>
                    <?php echo htmlspecialchars($order["delivery_pincode"] ?? "Not provided"); ?>
                </p>

                <p><strong>Landmark:</strong>
                    <?php echo htmlspecialchars($order["delivery_landmark"] ?? "Not provided"); ?>
                </p>
            </div>

            <h3>🛍️ Ordered Products</h3>

            <?php
            $order_id = (int)$order["id"];

            $item_stmt = mysqli_prepare($conn,
                "SELECT p.product_name, oi.quantity, oi.price
                 FROM order_items oi
                 JOIN products p ON oi.product_id = p.id
                 WHERE oi.order_id = ? AND p.seller_id = ?"
            );

            mysqli_stmt_bind_param($item_stmt, "ii", $order_id, $seller_id);
            mysqli_stmt_execute($item_stmt);
            $items = mysqli_stmt_get_result($item_stmt);
            ?>

            <?php while ($item = mysqli_fetch_assoc($items)) { ?>

                <p>
                    <?php echo htmlspecialchars($item["product_name"]); ?>
                    — Quantity: <?php echo (int)$item["quantity"]; ?>
                    — ₹<?php echo number_format((float)$item["price"], 2); ?>
                </p>

            <?php } ?>

        </div>

    <?php } ?>

<?php } else { ?>

    <h3 style="text-align:center;">
        No orders received yet.
    </h3>

<?php } ?>

</body>
</html>