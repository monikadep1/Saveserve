<?php
session_start();
include "config/database.php";

if (!isset($_SESSION["user_id"])) {
    die("Please login first.");
}

$user_id = $_SESSION["user_id"];
$message = "";

// Save profile details
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $phone = trim($_POST["phone"]);
    $address = trim($_POST["address"]);
    $city = trim($_POST["city"]);
    $pincode = trim($_POST["pincode"]);
    $landmark = trim($_POST["landmark"]);

    if ($name == "" || $phone == "" || $address == "" ||
        $city == "" || $pincode == "") {

        $message = "Please fill all required fields.";

    } else {

        $stmt = mysqli_prepare($conn,
            "UPDATE users
             SET name = ?, phone = ?, address = ?,
                 city = ?, pincode = ?, landmark = ?
             WHERE id = ?");

        mysqli_stmt_bind_param(
            $stmt, "ssssssi",
            $name, $phone, $address,
            $city, $pincode, $landmark, $user_id
        );

        if (mysqli_stmt_execute($stmt)) {
            $_SESSION["name"] = $name;
            $message = "Profile updated successfully!";
        } else {
            $message = "Unable to update profile.";
        }

        mysqli_stmt_close($stmt);
    }
}

// Get existing profile details
$stmt = mysqli_prepare($conn,
    "SELECT name, phone, address, city, pincode, landmark
     FROM users WHERE id = ?");

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$user = mysqli_fetch_assoc($result);

mysqli_stmt_close($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Profile - SaveServe</title>

    <style>
        body {
            font-family: Arial;
            background: #f2f8f2;
            padding: 20px;
        }

        .container {
            background: white;
            max-width: 450px;
            margin: auto;
            padding: 25px;
            border-radius: 12px;
        }

        h1 {
            color: #228b22;
            text-align: center;
        }

        input, textarea {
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

    <h1>My Profile 👤</h1>

    <?php if ($message != "") { ?>
        <p class="message">
            <?php echo htmlspecialchars($message); ?>
        </p>
    <?php } ?>

    <form method="POST">

        <label>Full Name *</label>
        <input type="text" name="name"
        value="<?php echo htmlspecialchars($user["name"] ?? ""); ?>"
        required>

        <label>Mobile Number *</label>
        <input type="tel" name="phone"
        value="<?php echo htmlspecialchars($user["phone"] ?? ""); ?>"
        required>

        <label>House Number and Street *</label>
        <textarea name="address" required><?php
        echo htmlspecialchars($user["address"] ?? "");
        ?></textarea>

        <label>City *</label>
        <input type="text" name="city"
        value="<?php echo htmlspecialchars($user["city"] ?? ""); ?>"
        required>

        <label>PIN Code *</label>
        <input type="text" name="pincode"
        value="<?php echo htmlspecialchars($user["pincode"] ?? ""); ?>"
        required>

        <label>Landmark (Optional)</label>
        <input type="text" name="landmark"
        value="<?php echo htmlspecialchars($user["landmark"] ?? ""); ?>">

        <button type="submit">Save Profile</button>

    </form>

    <br>
    <a href="index.php">Back to Home</a>

</div>

</body>
</html>