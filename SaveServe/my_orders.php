<?php
session_start();
include "config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "customer") {
    die("Please login as a customer to view your orders.");
}

$customer_id = $_SESSION["user_id"];

$stmt = mysqli_prepare($conn,
    "SELECT * FROM orders
     WHERE customer_id = ?
     ORDER BY order_date DESC");

mysqli_stmt_bind_param($stmt, "i", $customer_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Orders - SaveServe</title>
    <style>
        body {
            font-family: Arial;
            background: #f2f8f2;
            padding: 20px;
        }

        h1 {
            color: #228b22;
        }

        .order {
            background: white;
            padding: 20px;
            margin-bottom: 20px;
            border-radius: 10px;
        }

        .status {
            color: #228b22;
            font-weight: bold;
        }
    </style>
</head>

<body>

<h1>My Orders 🛍️</h1>

<?php if (mysqli_num_rows($result) > 0) { ?>

    <?php while ($order = mysqli_fetch_assoc($result)) { ?>

        <div class="order">

            <h3>Order #<?php echo $order["id"]; ?></h3>

            <p>
                Total Amount: ₹<?php
                echo number_format($order["total_amount"], 2);
                ?>
            </p>

            <p class="status">
    Current Status: <?php echo htmlspecialchars($order["order_status"]); ?>
</p>

<?php
$tracking_steps = [
    "Pending",
    "Confirmed",
    "Packed",
    "Shipped",
    "Out for Delivery",
    "Delivered"
];

$current_status = $order["order_status"];

$step_index = array_search($current_status, $tracking_steps);

if ($current_status == "Completed") {
    $step_index = 5;
}
?>

<div style="margin:20px 0; padding:15px; background:#f4faf5;
            border-radius:10px;">

    <h4>🚚 Order Tracking</h4>

    <?php foreach ($tracking_steps as $index => $step) { ?>

        <p style="font-weight:bold;
            color:<?php echo ($step_index !== false && $step_index !== null && $index <= $step_index) ? '#176b45' : '#999'; ?>;">

            <?php echo ($step_index !== false && $step_index !== null && $index <= $step_index) ? '✅' : '⚪'; ?>

            <?php echo htmlspecialchars($step); ?>

        </p>

    <?php } ?>

    <?php if ($current_status == "Cancelled") { ?>
        <p style="color:#c43d42; font-weight:bold;">
            ❌ This order has been cancelled.
        </p>
    <?php } ?>

</div>
<?php if (!empty($order["delivery_person_name"])) { ?>

    <div style="background:#eaf5ff;
                padding:15px;
                border-radius:10px;
                margin:15px 0;">

        <h4>🚚 Delivery Person Details</h4>

        <p>
            <strong>Name:</strong>
            <?php echo htmlspecialchars($order["delivery_person_name"]); ?>
        </p>

        <p>
            <strong>Mobile:</strong>
            <?php echo htmlspecialchars($order["delivery_person_phone"] ?? "Not available"); ?>
        </p>

        <p>
            <strong>Expected Delivery:</strong>
            <?php echo htmlspecialchars($order["expected_delivery_date"] ?? "Not available"); ?>
        </p>

    </div>

<?php } ?>

            <p>
                Order Date: <?php echo $order["order_date"]; ?>
            </p>

            <h4>Ordered Products:</h4>

            <?php
            $order_id = $order["id"];

            $item_stmt = mysqli_prepare($conn,
                "SELECT products.product_name,
                        order_items.quantity,
                        order_items.price
                 FROM order_items
                 JOIN products
                 ON order_items.product_id = products.id
                 WHERE order_items.order_id = ?");

            mysqli_stmt_bind_param($item_stmt, "i", $order_id);
            mysqli_stmt_execute($item_stmt);

            $item_result = mysqli_stmt_get_result($item_stmt);

            while ($item = mysqli_fetch_assoc($item_result)) {
            ?>

                <p>
                    <?php echo htmlspecialchars($item["product_name"]); ?>
                    - Quantity: <?php echo $item["quantity"]; ?>
                    - Price: ₹<?php echo number_format($item["price"], 2); ?>
                </p>

            <?php
            }

            mysqli_stmt_close($item_stmt);
            ?>

        </div>
        <?php if (in_array($order["order_status"], ["Pending", "Confirmed"], true)) { ?>

    <form action="cancel_order.php" method="POST"
          onsubmit="return confirm('Are you sure you want to cancel this order?');">

        <input type="hidden" name="order_id"
               value="<?php echo (int)$order['id']; ?>">

        <button type="submit"
                style="background:#c43d42; color:white;
                padding:12px 22px; border:none;
                border-radius:8px; cursor:pointer;
                font-weight:bold;">

            ❌ Cancel Order

        </button>

    </form>

<?php } elseif ($order["order_status"] == "Cancelled") { ?>

    <p style="color:#c43d42; font-weight:bold;">
        ❌ This order has been cancelled.
    </p>

<?php } ?>

    <?php } ?>

<?php } else { ?>

    <p>You haven't placed any orders yet!</p>

<?php } ?>

<a href="products.php">Continue Shopping</a>

</body>
</html>

<?php
mysqli_stmt_close($stmt);
?>