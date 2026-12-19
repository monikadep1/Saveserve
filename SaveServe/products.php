<?php
include "config/database.php";
session_start();

$customer_name = $_SESSION["name"] ?? "Customer";
$user_role = $_SESSION["role"] ?? "";

$search = trim($_GET["search"] ?? "");
$category = trim($_GET["category"] ?? "");

$sql = "SELECT * FROM products
        WHERE quantity > 0
        AND (expiry_date IS NULL OR expiry_date >= CURDATE())";

if ($search !== "") {
    $sql .= " AND product_name LIKE ?";
}

if ($category !== "") {
    $sql .= " AND category = ?";
}

$sql .= " ORDER BY created_at DESC";

$stmt = mysqli_prepare($conn, $sql);

if ($search !== "" && $category !== "") {
    $search_term = "%" . $search . "%";
    mysqli_stmt_bind_param($stmt, "ss", $search_term, $category);
} elseif ($search !== "") {
    $search_term = "%" . $search . "%";
    mysqli_stmt_bind_param($stmt, "s", $search_term);
} elseif ($category !== "") {
    mysqli_stmt_bind_param($stmt, "s", $category);
}

mysqli_stmt_execute($stmt);
$result = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Products - SaveServe</title>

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
            padding: 20px;
            text-align: center;
        }

        h1 {
            margin: 0;
        }

        .products {
            padding: 35px 20px;
            text-align: center;
        }

        .product-card {
    display: inline-block;
    background: white;
    width: 280px;
    padding: 18px;
    margin: 15px;
    border-radius: 16px;
    box-shadow: 0 5px 18px #0002;
    vertical-align: top;
    transition: 0.3s;
    text-align: left;
}

.product-card:hover {
    transform: translateY(-6px);
    box-shadow: 0 9px 22px #0003;
}

.product-card img {
    width: 100%;
    height: 210px;
    object-fit: cover;
    border-radius: 12px;
}

.product-card h3 {
    color: #176b45;
    margin-top: 15px;
}

        .product-card h3 {
            color: #176b45;
        }

        .price {
            color: #176b45;
            font-weight: bold;
            font-size: 19px;
        }

        .old-price {
            color: gray;
            text-decoration: line-through;
        }

        button {
            background: #176b45;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        a {
            text-decoration: none;
        }
    </style>
</head>

<body>
    <?php if ($user_role == "customer") { ?>

<a href="cart.php"
   style="float:right; background:#2876c7; color:white;
   padding:10px 20px; border-radius:8px;
   text-decoration:none; font-weight:bold; margin:15px;">
   🛒 My Cart
</a>

<?php } ?>
<?php if ($user_role == "customer") { ?>

<a href="my_orders.php"
   style="float:right; background:#2876c7; color:white;
   padding:10px 20px; border-radius:8px;
   text-decoration:none; font-weight:bold; margin:15px;">
   📦 My Orders
</a>
<a href="notifications.php"
   style="float:right; background:#2876c7; color:white;
   padding:10px 20px; border-radius:8px;
   text-decoration:none; font-weight:bold; margin:15px;">
   📩 My Notifications
</a>
<?php } ?>
    <a href="logout.php"
   style="float:right; background:#c43d42; color:white;
   padding:10px 20px; border-radius:8px;
   text-decoration:none; font-weight:bold; margin:15px;">
   🚪 Logout
</a>

<header>
    <h1>SaveServe 🌱</h1>

<p>Save More, Waste Less!</p>

<p>
    Welcome, <?php echo htmlspecialchars($customer_name); ?>! ❤️
</p>
</header>

<section class="products">

    <?php if ($user_role == "seller") { ?>
    <h2>Browse Available Products 🌱</h2>
<?php } else { ?>
    <h2>Explore Products 🛍️</h2>
<?php } ?>
<?php if ($user_role == "customer") { ?>

<form method="GET" action="products.php"
      style="margin:25px auto; display:flex; gap:10px;
      justify-content:center; flex-wrap:wrap;">

    <input
        type="text"
        name="search"
        placeholder="🔍 Search products..."
        value="<?php echo htmlspecialchars($search); ?>"
        style="padding:12px; width:250px;
        border:1px solid #ccc; border-radius:8px;"
    >

    <select name="category"
            style="padding:12px; border:1px solid #ccc;
            border-radius:8px;">

        <option value="">All Categories</option>
        <option value="Fruits" <?php if($category=="Fruits") echo "selected"; ?>>Fruits</option>
        <option value="Vegetables" <?php if($category=="Vegetables") echo "selected"; ?>>Vegetables</option>
        <option value="Food" <?php if($category=="Food") echo "selected"; ?>>Food</option>
        <option value="Used Clothes" <?php if($category=="Used Clothes") echo "selected"; ?>>Used Clothes</option>
        <option value="Woollen Clothes" <?php if($category=="Woollen Clothes") echo "selected"; ?>>Woollen Clothes</option>
        <option value="Handmade" <?php if($category=="Handmade") echo "selected"; ?>>Handmade</option>
        <option value="Stationery" <?php if($category=="Stationery") echo "selected"; ?>>Stationery</option>
        <option value="Household" <?php if($category=="Household") echo "selected"; ?>>Household</option>
        <option value="Other" <?php if($category=="Other") echo "selected"; ?>>Other</option>

    </select>

    <button type="submit">Search</button>

    <a href="products.php"
       style="background:#777; color:white; padding:10px 18px;
       border-radius:5px;">
       Reset
    </a>

</form>
<?php } ?>

    <?php if (mysqli_num_rows($result) > 0) { ?>

        <?php while ($product = mysqli_fetch_assoc($result)) { ?>

            <div class="product-card">
                <?php if (!empty($product["image"])) { ?>

    <img
        src="<?php echo htmlspecialchars($product["image"]); ?>"
        alt="<?php echo htmlspecialchars($product["product_name"]); ?>"
        style="width:100%; height:200px; object-fit:cover; border-radius:10px;"
    >

<?php } else { ?>

    <p>No product image available</p>

<?php } ?>

                <h3>
                    <?php echo htmlspecialchars($product["product_name"]); ?>
                </h3>

                <p>
                    <?php echo htmlspecialchars($product["description"]); ?>
                </p>

                <p>
                    Category:
                    <?php echo htmlspecialchars($product["category"]); ?>
                </p>

                <p class="old-price">
                    ₹<?php echo $product["original_price"]; ?>
                </p>

                <p class="price">
                    ₹<?php echo $product["discounted_price"]; ?>
                </p>

                <p>
                    Available Quantity:
                    <?php echo $product["quantity"]; ?>
                </p>

                <p>
                    Expiry Date:
                    <?php echo $product["expiry_date"]; ?>
                </p>

                <a href="product_details.php?id=<?php echo (int)$product['id']; ?>">
    <button>View Product</button>
</a>

            </div>

        <?php } ?>

    <?php } else { ?>

        <h3>No products available right now.</h3>

    <?php } ?>

    <br><br>

    <a href="index.php">
        <button>Back to Home</button>
    </a>

</section>

</body>
</html>