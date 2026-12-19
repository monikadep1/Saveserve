<?php
include "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = trim($_POST["name"]);
    $email = trim($_POST["email"]);
    $password = password_hash($_POST["password"], PASSWORD_DEFAULT);
    $role = $_POST["role"];

    if ($role != "customer" && $role != "seller") {
        $message = "Please select a valid role.";
    } else {
        $stmt = mysqli_prepare($conn,
            "INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");

        mysqli_stmt_bind_param($stmt, "ssss", $name, $email, $password, $role);

        if (mysqli_stmt_execute($stmt)) {
            $message = "Registration successful! You can now login.";
        } else {
            $message = "Registration failed. Email may already exist.";
        }

        mysqli_stmt_close($stmt);
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Register - SaveServe</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #e2f3e8;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            width: 350px;
            border-radius: 12px;
            box-shadow: 0 3px 15px #0002;
        }

        h2 {
            color: #176b45;
            text-align: center;
        }

        input, select, button {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            box-sizing: border-box;
        }

        button {
            background: #176b45;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }

        .message {
            color: green;
            text-align: center;
        }

        a {
            color: #176b45;
        }
    </style>
</head>

<body>

<div class="container">
    <h2>Create Account 🌱</h2>

    <?php if ($message != "") { ?>
        <p class="message"><?php echo $message; ?></p>
    <?php } ?>

    <form method="POST">
        <input type="text" name="name" placeholder="Full Name" required>

        <input type="email" name="email" placeholder="Email Address" required>

        <input type="password" name="password" placeholder="Password" required>

        <select name="role" required>
            <option value="">Select Role</option>
            <option value="customer">Customer</option>
            <option value="seller">Seller</option>
        </select>

        <button type="submit">Register</button>
    </form>

    <p style="text-align:center;">
        Already have an account? <a href="login.php">Login</a>
    </p>

    <p style="text-align:center;">
        <a href="index.php">Back to Home</a>
    </p>
</div>

</body>
</html>