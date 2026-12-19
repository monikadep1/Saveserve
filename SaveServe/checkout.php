
<?php
session_start();
include "config/database.php";

// Check login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION["user_id"];

// Fetch customer details
$stmt = mysqli_prepare($conn,
    "SELECT name, phone, address, city, pincode, landmark
     FROM users WHERE id = ?"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);

// Check customer profile
if (!$user) {
    die("User profile not found. Please update your profile.");
}

// Initialize cart and total
if (!isset($_SESSION["cart"]) || !is_array($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$total = 0;

// Calculate total using database product prices
foreach ($_SESSION["cart"] as $id => $quantity) {

    $id = (int)$id;
    $quantity = (int)$quantity;

    if ($id <= 0 || $quantity <= 0) {
        continue;
    }

    $stmt = mysqli_prepare($conn,
        "SELECT discounted_price
         FROM products
         WHERE id = ?"
    );

    mysqli_stmt_bind_param($stmt, "i", $id);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $product = mysqli_fetch_assoc($result);

    if ($product) {
        $subtotal = (float)$product["discounted_price"] * $quantity;
        $total += $subtotal;
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>SaveServe Checkout</title>

    <style>
        * {
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            margin: 0;
            background: #f1f8f3;
            color: #26352b;
        }

        header {
            background: #176b45;
            color: white;
            text-align: center;
            padding: 25px;
        }

        .container {
            max-width: 650px;
            margin: 35px auto;
            padding: 20px;
        }

        .card {
            background: white;
            padding: 25px;
            margin-bottom: 22px;
            border-radius: 15px;
            box-shadow: 0 4px 15px #0002;
        }

        h2 {
            color: #176b45;
        }

        .details {
            line-height: 2;
        }

        .edit {
            color: #2876c7;
            text-decoration: none;
            font-weight: bold;
        }

        .total {
            background: #e2f3e8;
            text-align: center;
            padding: 22px;
            border-radius: 12px;
            margin-bottom: 20px;
        }

        .total h2 {
            font-size: 27px;
            margin: 5px;
        }

        .place-order {
            width: 100%;
            background: #176b45;
            color: white;
            padding: 15px;
            border: none;
            border-radius: 10px;
            font-size: 17px;
            font-weight: bold;
            cursor: pointer;
        }

        .place-order:hover {
            background: #105535;
        }

        .back {
            display: block;
            text-align: center;
            margin-top: 20px;
            color: #2876c7;
            text-decoration: none;
            font-weight: bold;
        }
    </style>
</head>

<body>

<header>
    <h1>SaveServe 🌱</h1>
    <p>Almost there! Complete your order ❤️</p>
</header>

<div class="container">

    <div class="card">

        <h2>🚚 Delivery Details</h2>

        <div class="details">

            <p><strong>Name:</strong>
            <?php echo htmlspecialchars($user["name"] ?? ""); ?></p>

            <p><strong>Mobile:</strong>
            <?php echo htmlspecialchars($user["phone"] ?? ""); ?></p>

            <p><strong>Address:</strong>
            <?php echo htmlspecialchars($user["address"] ?? ""); ?></p>

            <p><strong>City:</strong>
            <?php echo htmlspecialchars($user["city"] ?? ""); ?></p>

            <p><strong>PIN Code:</strong>
            <?php echo htmlspecialchars($user["pincode"] ?? ""); ?></p>

            <p><strong>Landmark:</strong>
            <?php echo htmlspecialchars($user["landmark"] ?? "Not provided"); ?></p>

        </div>

        <a href="profile.php" class="edit">
            ✏️ Edit Delivery Details
        </a>

    </div>

    <div class="total">

        <p>💰 Your Total Amount</p>

        <h2>
            ₹<?php echo number_format($total, 2); ?>
        </h2>

    </div>

    <?php if ($total > 0) { ?>

        <form action="place_order.php" method="POST">

            <button type="submit" class="place-order">
                🎉 Place My Order
            </button>

        </form>

    <?php } else { ?>

        <p style="text-align:center;color:red;">
            Your cart is empty. Please add products first.
        </p>

    <?php } ?>

    <a href="cart.php" class="back">
        ← Back to Shopping Cart
    </a>

</div>

</body>
</html>
