<?php
session_start();

include "config/database.php";

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = mysqli_prepare($conn, "SELECT id, name, password, role FROM users WHERE email = ?");
    mysqli_stmt_bind_param($stmt, "s", $email);
    mysqli_stmt_execute($stmt);

    $result = mysqli_stmt_get_result($stmt);
    $user = mysqli_fetch_assoc($result);

    if ($user && password_verify($password, $user["password"])) {

        $_SESSION["user_id"] = $user["id"];
        $_SESSION["name"] = $user["name"];
        $_SESSION["role"] = $user["role"];

        if ($user["role"] == "seller") {

    header("Location: seller_dashboard.php");

} else {

    header("Location: products.php");

}

exit();

    } else {
        $message = "Invalid email or password!";
    }

    mysqli_stmt_close($stmt);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login - SaveServe</title>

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

        input, button {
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
            color: red;
            text-align: center;
        }

        a {
            color: #176b45;
        }
    </style>
</head>

<body>

<div class="container">

    <h2>Welcome Back 🌱</h2>

    <?php if ($message != "") { ?>
        <p class="message"><?php echo htmlspecialchars($message); ?></p>
    <?php } ?>

    <form method="POST">

        <input type="email" name="email"
               placeholder="Email Address" required>

        <input type="password" name="password"
               placeholder="Password" required>

        <button type="submit">Login</button>

    </form>

    <p style="text-align:center;">
        Don't have an account?
        <a href="register.php">Register</a>
    </p>

    <p style="text-align:center;">
        <a href="index.php">Back to Home</a>
    </p>

</div>

</body>
</html>