<?php
include "config/database.php";
session_start();

$user_role = $_SESSION["role"] ?? "";

if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    die("Invalid product.");
}

$id = (int) $_GET["id"];

$stmt = mysqli_prepare($conn,
    "SELECT p.*, 
            u.name AS seller_name,
            u.phone AS seller_phone,
            u.email AS seller_email
     FROM products p
     JOIN users u ON p.seller_id = u.id
     WHERE p.id = ?"
);
mysqli_stmt_bind_param($stmt, "i", $id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Product not found.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Product Details - SaveServe</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e2f3e8;
            padding: 30px;
        }

        .container {
            background: white;
            max-width: 450px;
            margin: 40px auto;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
        }

        h2 {
            color: #176b45;
        }

        .price {
            color: #176b45;
            font-size: 24px;
            font-weight: bold;
        }

        .old-price {
            text-decoration: line-through;
            color: gray;
        }

        a {
            display: inline-block;
            background: #176b45;
            color: white;
            padding: 12px 20px;
            text-decoration: none;
            border-radius: 5px;
        }
    </style>
</head>

<body>

<div class="container">
    <div style="display:flex; flex-wrap:wrap; gap:12px;">

<?php
$images = [
    $product["image"],
    $product["image2"],
    $product["image3"]
];

foreach ($images as $photo) {
    if (!empty($photo)) {
?>

    <img
        src="<?php echo htmlspecialchars($photo); ?>"
        alt="Product photo"
        style="width:200px; height:200px; object-fit:cover; border-radius:10px;"
    >

<?php
    }
}
?>

</div>

    <h2><?php echo htmlspecialchars($product["product_name"]); ?></h2>

    <p><?php echo htmlspecialchars($product["description"]); ?></p>

    <p>Category: <?php echo htmlspecialchars($product["category"]); ?></p>
    <p>Condition: <?php echo htmlspecialchars($product["condition_status"] ?? "Not specified"); ?></p>

<p>Size: <?php echo htmlspecialchars($product["size"] ?? "Not specified"); ?></p>

<p>Material: <?php echo htmlspecialchars($product["material"] ?? "Not specified"); ?></p>
<?php if ($user_role == "customer") { ?>
<div style="background:#e2f3e8; padding:20px; border-radius:12px; margin:20px 0;">

    <h3 style="color:#176b45;">👤 Contact Seller</h3>

    <p>
        <strong>Seller Name:</strong>
        <?php echo htmlspecialchars($product["seller_name"]); ?>
    </p>

    <p>
        <strong>Phone:</strong>
        <?php echo htmlspecialchars($product["seller_phone"] ?? "Not provided"); ?>
    </p>

    <p>
        <strong>Email:</strong>
        <?php echo htmlspecialchars($product["seller_email"]); ?>
    </p>

    <?php if (!empty($product["seller_phone"])) { ?>
        <a href="tel:<?php echo htmlspecialchars($product["seller_phone"]); ?>"
           style="background:#176b45; color:white; padding:10px 16px;
           border-radius:8px; text-decoration:none;">
            📞 Call Seller
        </a>
    <?php } ?>

    <?php if (!empty($product["seller_email"])) { ?>
        <a href="mailto:<?php echo htmlspecialchars($product["seller_email"]); ?>"
           style="background:#2876c7; color:white; padding:10px 16px;
           border-radius:8px; text-decoration:none;">
            ✉️ Email Seller
        </a>
    <?php } ?>

</div>
<?php } ?>
<?php if ($user_role == "customer") { ?>

    <p class="old-price">
        Original Price: ₹<?php echo $product["original_price"]; ?>
    </p>

    <p class="price">
        Discounted Price: ₹<?php echo $product["discounted_price"]; ?>
    </p>

    <p>Available Quantity: <?php echo (int)$product["quantity"]; ?></p>

<p style="font-weight:bold; color:<?php echo $product['quantity'] > 0 ? '#176b45' : '#c43d42'; ?>;">
    <?php echo $product['quantity'] > 0 ? 'Available' : 'Out of Stock'; ?>
</p>

    <p>Expiry Date: <?php echo $product["expiry_date"]; ?></p>

    <?php if ($product["quantity"] > 0) { ?>

    <a href="add_to_cart.php?id=<?php echo (int)$product['id']; ?>"
       style="background:#176b45; color:white; padding:12px 22px;
       border-radius:8px; text-decoration:none; font-weight:bold;">
        🛒 Add to Cart
    </a>

<?php } else { ?>

    <button disabled
            style="background:#999; color:white; padding:12px 22px;
            border:none; border-radius:8px; font-weight:bold;">
        Out of Stock
    </button>

<?php } ?>
<?php } ?>

<br><br>

    <a href="products.php">Back to Products</a>

</div>

</body>
</html>