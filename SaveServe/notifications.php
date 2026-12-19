<?php
session_start();
include "config/database.php";

if (!isset($_SESSION["user_id"]) || $_SESSION["role"] != "customer") {
    header("Location: login.php");
    exit();
}

$user_id = (int)$_SESSION["user_id"];

$stmt = mysqli_prepare($conn,
    "SELECT * FROM notifications
     WHERE user_id = ?
     ORDER BY created_at DESC"
);

mysqli_stmt_bind_param($stmt, "i", $user_id);
mysqli_stmt_execute($stmt);
$notifications = mysqli_stmt_get_result($stmt);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Notifications - SaveServe</title>
    <style>
        body {
            font-family: Arial;
            background: #f1f8f3;
            margin: 0;
            padding: 20px;
        }

        h2 {
            color: #176b45;
            text-align: center;
        }

        .notification {
            background: white;
            padding: 18px;
            margin: 15px auto;
            max-width: 600px;
            border-radius: 10px;
            box-shadow: 0 2px 8px #ccc;
        }

        .date {
            color: gray;
            font-size: 13px;
        }

        .back {
            display: block;
            text-align: center;
            color: #176b45;
            margin: 20px;
        }
    </style>
</head>
<body>

<h2>📩 My SMS Notifications</h2>

<?php if (mysqli_num_rows($notifications) > 0) { ?>

    <?php while ($note = mysqli_fetch_assoc($notifications)) { ?>

        <div class="notification">
            <h3>📱 SaveServe SMS (Demo)</h3>

            <p>
                <?php echo htmlspecialchars($note["message"]); ?>
            </p>

            <p class="date">
                <?php echo htmlspecialchars($note["created_at"]); ?>
            </p>
        </div>

    <?php } ?>

<?php } else { ?>

    <p style="text-align:center;">
        No notifications yet.
    </p>

<?php } ?>

<a class="back" href="my_orders.php">⬅ Back to My Orders</a>

</body>
</html>