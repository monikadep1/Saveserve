<?php
session_start();
include "config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "seller") {
    header("Location: login.php");
    exit();
}

$seller_id = (int) $_SESSION["user_id"];

if (!isset($_GET["id"]) || !ctype_digit($_GET["id"])) {
    die("Invalid product.");
}

$id = (int) $_GET["id"];

$message = "";

// Update product
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["product_name"]);
    $description = trim($_POST["description"]);
    $category = $_POST["category"];
    $original_price = (float) $_POST["original_price"];
    $discounted_price = (float) $_POST["discounted_price"];
    $quantity = (int) $_POST["quantity"];
    $expiry_date = !empty($_POST["expiry_date"])
        ? $_POST["expiry_date"] : null;
    $condition = $_POST["condition_status"] ?? "";
    $size = trim($_POST["size"] ?? "");
    $material = trim($_POST["material"] ?? "");

    $stmt = mysqli_prepare($conn,
        "UPDATE products
         SET product_name=?, description=?, category=?,
             original_price=?, discounted_price=?, quantity=?,
             expiry_date=?, condition_status=?, size=?, material=?
         WHERE id=? AND seller_id=?"
    );

    mysqli_stmt_bind_param(
        $stmt,
        "sssddissssii",
        $name,
        $description,
        $category,
        $original_price,
        $discounted_price,
        $quantity,
        $expiry_date,
        $condition,
        $size,
        $material,
        $id,
        $seller_id
    );

    if (mysqli_stmt_execute($stmt)) {
        $message = "Product updated successfully!";
    } else {
        $message = "Unable to update product.";
    }

    mysqli_stmt_close($stmt);
}

// Get seller's product
$stmt = mysqli_prepare($conn,
    "SELECT * FROM products WHERE id=? AND seller_id=?"
);

mysqli_stmt_bind_param($stmt, "ii", $id, $seller_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$product = mysqli_fetch_assoc($result);

if (!$product) {
    die("Product not found or access denied.");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Product - SaveServe</title>
    <style>
        body {
            font-family: Arial;
            background: #e2f3e8;
            padding: 20px;
        }

        .container {
            background: white;
            max-width: 550px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
        }

        input, textarea, select, button {
            width: 100%;
            padding: 12px;
            margin: 8px 0;
            box-sizing: border-box;
        }

        button {
            background: #176b45;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }

        h2 {
            color: #176b45;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Edit Your Product 🌱</h2>

    <p><?php echo htmlspecialchars($message); ?></p>

    <form method="POST">

        <label>Product Name</label>
        <input type="text" name="product_name"
        value="<?php echo htmlspecialchars($product["product_name"]); ?>" required>

        <label>Description</label>
        <textarea name="description"><?php echo htmlspecialchars($product["description"] ?? ""); ?></textarea>

        <label>Category</label>
        <select name="category" required>
            <?php
            $categories = [
                "Fruits", "Vegetables", "Food", "Used Clothes",
                "Woollen Clothes", "Handmade", "Stationery",
                "Household", "Other"
            ];

            foreach ($categories as $cat) {
                $selected = ($product["category"] == $cat) ? "selected" : "";
                echo '<option value="' . htmlspecialchars($cat) . '" ' . $selected . '>' . htmlspecialchars($cat) . '</option>';
            }
            ?>
        </select>

        <label>Original Price</label>
        <input type="number" name="original_price" step="0.01"
        value="<?php echo htmlspecialchars($product["original_price"]); ?>" required>

        <label>Discounted Price</label>
        <input type="number" name="discounted_price" step="0.01"
        value="<?php echo htmlspecialchars($product["discounted_price"]); ?>" required>

        <label>Quantity</label>
        <input type="number" name="quantity" min="0"
        value="<?php echo htmlspecialchars($product["quantity"]); ?>" required>

        <label>Expiry Date (optional)</label>
        <input type="date" name="expiry_date"
        value="<?php echo htmlspecialchars($product["expiry_date"] ?? ""); ?>">

        <label>Condition</label>
        <select name="condition_status">
            <option value="">Select Condition</option>
            <?php
            $conditions = ["New", "Like New", "Good", "Used"];
            foreach ($conditions as $c) {
                $selected = ($product["condition_status"] == $c) ? "selected" : "";
                echo '<option value="' . htmlspecialchars($c) . '" ' . $selected . '>' . htmlspecialchars($c) . '</option>';
            }
            ?>
        </select>

        <label>Size</label>
        <input type="text" name="size"
        value="<?php echo htmlspecialchars($product["size"] ?? ""); ?>">

        <label>Material</label>
        <input type="text" name="material"
        value="<?php echo htmlspecialchars($product["material"] ?? ""); ?>">

        <button type="submit">Save Changes</button>

    </form>

    <br>
    <a href="my_products.php">Back to My Products</a>

</div>

</body>
</html>