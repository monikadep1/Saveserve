<?php
session_start();
include "config/database.php";

if (!isset($_SESSION["cart"])) {
    $_SESSION["cart"] = [];
}

$total = 0;
?>

<!DOCTYPE html>
<html>
<head>
    <title>Shopping Cart - SaveServe</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e2f3e8;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 600px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
        }

        h2 {
            color: #176b45;
            text-align: center;
        }

        .item {
            padding: 15px;
            border-bottom: 1px solid #ddd;
        }

        .price {
            color: #176b45;
            font-weight: bold;
        }

        a {
            color: #176b45;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>My Shopping Cart 🛒</h2>

    <?php if (empty($_SESSION["cart"])) { ?>

        <p>Your cart is empty!</p>

    <?php } else { ?>

        <?php foreach ($_SESSION["cart"] as $id => $quantity) {

            $stmt = mysqli_prepare($conn,
                "SELECT * FROM products WHERE id = ?");

            mysqli_stmt_bind_param($stmt, "i", $id);
            mysqli_stmt_execute($stmt);

            $result = mysqli_stmt_get_result($stmt);
            $product = mysqli_fetch_assoc($result);

            if ($product) {
                $subtotal = $product["discounted_price"] * $quantity;
                $total += $subtotal;
        ?>

            <div class="item">

                <h3>
                    <?php echo htmlspecialchars($product["product_name"]); ?>
                </h3>

                <div style="display:flex; align-items:center; gap:15px;">

    <form action="update_cart.php" method="POST">
        <input type="hidden" name="id"
               value="<?php echo $id; ?>">
        <input type="hidden" name="action" value="minus">
        <button type="submit">−</button>
    </form>

    <strong><?php echo $quantity; ?></strong>

    <form action="update_cart.php" method="POST">
        <input type="hidden" name="id"
               value="<?php echo $id; ?>">
        <input type="hidden" name="action" value="plus">
        <button type="submit">+</button>
    </form>

</div>

                <p class="price">
                    Subtotal: ₹<?php echo number_format($subtotal, 2); ?>
                </p>

            </div>

        <?php
            }
            mysqli_stmt_close($stmt);
        } ?>

        <h3>Total: ₹<?php echo number_format($total, 2); ?></h3>

    <?php } ?>

    <br>
    <br><br>

<div style="display:flex; gap:15px; flex-wrap:wrap;
            justify-content:center; margin:30px 0;">

    <a href="checkout.php"
       style="background:linear-gradient(135deg,#176b45,#239b65);
       color:white; padding:14px 28px; border-radius:12px;
       text-decoration:none; font-weight:bold; font-size:16px;
       box-shadow:0 4px 12px #176b4540;">
        🛒 Proceed to Checkout
    </a>

    <a href="products.php"
       style="background:linear-gradient(135deg,#2876c7,#4799e8);
       color:white; padding:14px 28px; border-radius:12px;
       text-decoration:none; font-weight:bold; font-size:16px;
       box-shadow:0 4px 12px #2876c740;">
        ← Continue Shopping
    </a>

</div>

</div>

</body>
</html>