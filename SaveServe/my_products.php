<?php
session_start();
include "config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "seller") {
    header("Location: login.php");
    exit();
}

$seller_id = (int) $_SESSION["user_id"];

$stmt = mysqli_prepare($conn,
    "SELECT * FROM products WHERE seller_id = ? ORDER BY created_at DESC"
);

mysqli_stmt_bind_param($stmt, "i", $seller_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Products - SaveServe</title>
    <style>
        body {
            font-family: Arial;
            background: #e2f3e8;
            margin: 0;
            padding: 20px;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .product {
            background: white;
            padding: 18px;
            margin: 15px 0;
            border-radius: 10px;
        }

        img {
            width: 150px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }

        a {
            color: #176b45;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>My Products 🌱</h1>

    <div style="display:flex; gap:12px; flex-wrap:wrap; margin:20px 0;">

    <a href="seller_dashboard.php"
       style="background:#176b45; color:white; padding:12px 20px;
       border-radius:8px; text-decoration:none; font-weight:bold;">
       🏠 Back to Dashboard
    </a>

    <a href="add_product.php"
       style="background:#2876c7; color:white; padding:12px 20px;
       border-radius:8px; text-decoration:none; font-weight:bold;">
       ➕ Add New Product
    </a>

</div>

    <?php if (mysqli_num_rows($result) == 0) { ?>

        <p>You haven't added any products yet.</p>

    <?php } ?>

    <?php while ($product = mysqli_fetch_assoc($result)) { ?>

        <div class="product">

            <?php if (!empty($product["image"])) { ?>
                <img
                    src="<?php echo htmlspecialchars($product["image"]); ?>"
                    alt="Product photo"
                >
            <?php } ?>

            <h2>
                <?php echo htmlspecialchars($product["product_name"]); ?>
            </h2>

            <p>Category:
                <?php echo htmlspecialchars($product["category"]); ?>
            </p>

            <p>Price: ₹
                <?php echo htmlspecialchars($product["discounted_price"]); ?>
            </p>

            <p>Available Quantity:
                <?php echo htmlspecialchars($product["quantity"]); ?>
            </p>
            <p style="font-weight:bold; color:<?php echo $product['quantity'] > 0 ? '#176b45' : '#c43d42'; ?>;">
    <?php echo $product['quantity'] > 0 ? 'Available' : 'Out of Stock'; ?>
</p>

            <div style="display:flex; gap:10px; flex-wrap:wrap; margin-top:15px;">

    <a href="product_details.php?id=<?php echo (int)$product['id']; ?>"
       style="background:#176b45; color:white; padding:10px 18px;
       border-radius:8px; text-decoration:none; font-weight:bold;">
       👁 View
    </a>

    <a href="edit_product.php?id=<?php echo (int)$product['id']; ?>"
       style="background:#2876c7; color:white; padding:10px 18px;
       border-radius:8px; text-decoration:none; font-weight:bold;">
       ✏️ Edit
    </a>

    <form method="POST" action="delete_product.php"
          onsubmit="return confirm('Are you sure you want to delete this product?');"
          style="margin:0;">

        <input type="hidden" name="id"
               value="<?php echo (int)$product['id']; ?>">

        <button type="submit"
                style="background:#c43d42; color:white;
                padding:10px 18px; border:none;
                border-radius:8px; font-weight:bold;
                cursor:pointer;">
            🗑 Delete
        </button>

    </form>

</div>
        </div>

    <?php } ?>

</div>

</body>
</html>