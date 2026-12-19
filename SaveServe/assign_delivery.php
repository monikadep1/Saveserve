<?php
session_start();
include "config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "seller") {
    header("Location: login.php");
    exit();
}

$seller_id = (int)$_SESSION["user_id"];
$order_id_for_form = $_GET["order_id"] ?? "";

if (!ctype_digit((string)$order_id_for_form) || (int)$order_id_for_form < 1) {
    die("Invalid order ID.");
}

$order_id_for_form = (int)$order_id_for_form;

$fetch = mysqli_prepare($conn,
    "SELECT o.delivery_person_name,
            o.delivery_person_phone,
            o.expected_delivery_date
     FROM orders o
     JOIN order_items oi ON o.id = oi.order_id
     JOIN products p ON oi.product_id = p.id
     WHERE o.id = ? AND p.seller_id = ?
     LIMIT 1"
);

mysqli_stmt_bind_param($fetch, "ii", $order_id_for_form, $seller_id);
mysqli_stmt_execute($fetch);
$existing = mysqli_fetch_assoc(mysqli_stmt_get_result($fetch));

if (!$existing) {
    die("Order not found.");
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $order_id = $_POST["order_id"] ?? "";
    $person_name = trim($_POST["delivery_person_name"] ?? "");
    $person_phone = trim($_POST["delivery_person_phone"] ?? "");
    $delivery_date = $_POST["expected_delivery_date"] ?? "";

    if (!ctype_digit((string)$order_id) ||
        $person_name === "" ||
        !preg_match('/^[0-9]{10,15}$/', $person_phone) ||
        !preg_match('/^\d{4}-\d{2}-\d{2}$/', $delivery_date)) {
        die("Please enter valid delivery details.");
    }

    $order_id = (int)$order_id;

    // Check that this order belongs to one of the seller's products
    $check = mysqli_prepare($conn,
        "SELECT COUNT(*) AS total
         FROM order_items oi
         JOIN products p ON oi.product_id = p.id
         JOIN orders o ON oi.order_id = o.id
         WHERE oi.order_id = ?
         AND p.seller_id = ?
         AND o.order_status NOT IN ('Cancelled', 'Delivered', 'Completed')"
    );

    mysqli_stmt_bind_param($check, "ii", $order_id, $seller_id);
    mysqli_stmt_execute($check);
    $result = mysqli_stmt_get_result($check);
    $data = mysqli_fetch_assoc($result);
    mysqli_stmt_close($check);

    if ($data["total"] < 1) {
        die("Order not found or delivery details cannot be changed.");
    }

    $update = mysqli_prepare($conn,
        "UPDATE orders
         SET delivery_person_name = ?,
             delivery_person_phone = ?,
             expected_delivery_date = ?
         WHERE id = ?"
    );

    mysqli_stmt_bind_param(
        $update, "sssi",
        $person_name, $person_phone, $delivery_date, $order_id
    );

    if (mysqli_stmt_execute($update)) {
        mysqli_stmt_close($update);
        header("Location: manage_orders.php?success=delivery_assigned");
        exit();
    } else {
        mysqli_stmt_close($update);
        die("Unable to save delivery details.");
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Assign Delivery - SaveServe</title>
</head>
<body style="font-family:Arial;background:#f2f8f3;padding:25px;">

    <h2>🚚 Assign Delivery Person</h2>

    <form method="POST"
          style="background:white;padding:25px;border-radius:12px;
                 max-width:450px;">

        <label>Order ID:</label><br>
        <input type="number" name="order_id"
       value="<?php echo htmlspecialchars($_GET['order_id'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
       required
       style="width:100%;padding:10px;margin:10px 0;"><br>

        <label>Delivery Person Name:</label><br>
        <input type="text" name="delivery_person_name"
       value="<?php echo htmlspecialchars($existing['delivery_person_name'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
       required
       style="width:100%;padding:10px;margin:10px 0;"><br>

        <label>Mobile Number:</label><br>
        <input type="tel" name="delivery_person_phone"
       value="<?php echo htmlspecialchars($existing['delivery_person_phone'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
       pattern="[0-9]{10,15}" required
       style="width:100%;padding:10px;margin:10px 0;"><br>

        <label>Expected Delivery Date:</label><br>
        <input type="date" name="expected_delivery_date"
               value="<?php echo htmlspecialchars($existing['expected_delivery_date'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
               required
               style="width:100%;padding:10px;margin:10px 0;"><br>

        <button type="submit"
                style="background:#176b45;color:white;padding:12px 22px;
                       border:none;border-radius:8px;cursor:pointer;">
            Save Delivery Details
        </button>

    </form>

    <p><a href="manage_orders.php">← Back to Orders</a></p>

</body>
</html>