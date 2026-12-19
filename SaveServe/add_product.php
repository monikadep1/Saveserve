<?php
session_start();
include "config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "seller") {
    die("Please login as a seller.");
}

$message = "";

function uploadImage($file) {

    if ($file["error"] == UPLOAD_ERR_NO_FILE) {
        return null;
    }

    if ($file["error"] != UPLOAD_ERR_OK) {
        throw new Exception("Image upload failed.");
    }

    if ($file["size"] > 5 * 1024 * 1024) {
        throw new Exception("Each image must be below 5 MB.");
    }

    $imageInfo = getimagesize($file["tmp_name"]);

    $allowed = [
        "image/jpeg" => "jpg",
        "image/png" => "png",
        "image/webp" => "webp"
    ];

    if (!$imageInfo ||
        !isset($allowed[$imageInfo["mime"]])) {
        throw new Exception("Only JPG, PNG and WEBP images are allowed.");
    }

    $filename = bin2hex(random_bytes(16)) .
                "." . $allowed[$imageInfo["mime"]];

    $destination = "uploads/" . $filename;

    if (!move_uploaded_file($file["tmp_name"], $destination)) {
        throw new Exception("Could not save the image.");
    }

    return $destination;
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $product_name = trim($_POST["product_name"]);
    $description = trim($_POST["description"]);
    $category = trim($_POST["category"]);
    $original_price = $_POST["original_price"];
    $discounted_price = $_POST["discounted_price"];
    $quantity = $_POST["quantity"];

    $expiry_date = !empty($_POST["expiry_date"])
        ? $_POST["expiry_date"] : null;

    $condition_status = $_POST["condition_status"] ?? null;
    $size = trim($_POST["size"] ?? "");
    $material = trim($_POST["material"] ?? "");

    $uploadedImages = [];

    if (
        $product_name == "" ||
        $category == "" ||
        !is_numeric($original_price) ||
        !is_numeric($discounted_price) ||
        !ctype_digit((string)$quantity) ||
        $original_price <= 0 ||
        $discounted_price <= 0 ||
        $discounted_price > $original_price ||
        $quantity <= 0
    ) {
        $message = "Please enter valid product details.";

    } else {

        try {

            $image = uploadImage($_FILES["image"]);
            if ($image) $uploadedImages[] = $image;

            $image2 = uploadImage($_FILES["image2"]);
            if ($image2) $uploadedImages[] = $image2;

            $image3 = uploadImage($_FILES["image3"]);
            if ($image3) $uploadedImages[] = $image3;

            $seller_id = $_SESSION["user_id"];

            $stmt = mysqli_prepare($conn,
                "INSERT INTO products
                (seller_id, product_name, description, category,
                 original_price, discounted_price, quantity,
                 expiry_date, image, image2, image3,
                 condition_status, size, material)
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

            mysqli_stmt_bind_param(
                $stmt,
                "isssddisssssss",
                $seller_id,
                $product_name,
                $description,
                $category,
                $original_price,
                $discounted_price,
                $quantity,
                $expiry_date,
                $image,
                $image2,
                $image3,
                $condition_status,
                $size,
                $material
            );

            if (mysqli_stmt_execute($stmt)) {
                $message = "Product added successfully!";
            } else {
                throw new Exception("Could not add product.");
            }

            mysqli_stmt_close($stmt);

        } catch (Throwable $e) {

            foreach ($uploadedImages as $path) {
                if (file_exists($path)) {
                    unlink($path);
                }
            }

            $message = $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Product - SaveServe</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f8f2;
            padding: 20px;
        }

        .container {
            background: white;
            max-width: 500px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
        }

        h1 {
            color: #228b22;
            text-align: center;
        }

        input, textarea, select {
            width: 100%;
            padding: 10px;
            margin: 8px 0 15px;
            box-sizing: border-box;
        }

        button {
            background: #228b22;
            color: white;
            padding: 12px;
            border: none;
            width: 100%;
            cursor: pointer;
        }

        .message {
            color: green;
            text-align: center;
        }
    </style>
</head>

<body>

<div class="container">

<h1>Add Product 🌱</h1>

<?php if ($message != "") { ?>
    <p class="message">
        <?php echo htmlspecialchars($message); ?>
    </p>
<?php } ?>

<form method="POST" enctype="multipart/form-data">

    <label>Product Name *</label>
    <input type="text" name="product_name" required>

    <label>Description</label>
    <textarea name="description"></textarea>

    <label>Category *</label>
    <select name="category" required>
        <option value="">Select Category</option>
        <option value="Fruits">Fruits</option>
        <option value="Vegetables">Vegetables</option>
        <option value="Food">Food Products</option>
        <option value="Used Clothes">Used Clothes</option>
        <option value="Woollen Clothes">Woollen Clothes</option>
        <option value="Handmade">Handmade Products</option>
        <option value="Stationery">Stationery</option>
        <option value="Household">Household Items</option>
        <option value="Other">Other Reusable Items</option>
    </select>

    <label>Original Price (₹) *</label>
    <input type="number" name="original_price" step="0.01" min="0.01" required>

    <label>Discounted Price (₹) *</label>
    <input type="number" name="discounted_price" step="0.01" min="0.01" required>

    <label>Available Quantity *</label>
    <input type="number" name="quantity" min="1" required>

    <label>Expiry Date (Food products only)</label>
    <input type="date" name="expiry_date">

    <label>Product Condition</label>
    <select name="condition_status">
        <option value="">Select Condition</option>
        <option value="New">New</option>
        <option value="Like New">Like New</option>
        <option value="Good">Good</option>
        <option value="Used">Used</option>
    </select>

    <label>Size (Clothes)</label>
    <input type="text" name="size" placeholder="S, M, L, XL etc.">

    <label>Material</label>
    <input type="text" name="material" placeholder="Cotton, Wool, etc.">

    <h3>Upload Product Photos 📸</h3>

    <label>Photo 1</label>
    <input type="file" name="image" accept="image/jpeg,image/png,image/webp">

    <label>Photo 2</label>
    <input type="file" name="image2" accept="image/jpeg,image/png,image/webp">

    <label>Photo 3</label>
    <input type="file" name="image3" accept="image/jpeg,image/png,image/webp">

    <p>Maximum 5 MB per photo. JPG, PNG and WEBP only.</p>

    <button type="submit">Add Product</button>

</form>

<br>
<a href="index.php">Back to Home</a>

</div>

</body>
</html>