<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SaveServe - Save More, Waste Less</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        body {
            background: #f7faf7;
            color: #26352b;
        }

        header {
            background: #176b45;
            color: white;
            padding: 20px 8%;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        header h2 {
            font-size: 27px;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin-left: 22px;
            font-weight: bold;
        }

        .hero {
            text-align: center;
            padding: 90px 20px;
            background: #e2f3e8;
        }

        .hero h1 {
            font-size: 42px;
            color: #176b45;
            margin-bottom: 18px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 28px;
        }

        .hero button {
            background: #176b45;
            color: white;
            border: none;
            padding: 14px 30px;
            border-radius: 6px;
            font-size: 16px;
            cursor: pointer;
        }

        .products {
            padding: 50px 8%;
            text-align: center;
        }

        .products h2 {
            font-size: 30px;
            margin-bottom: 30px;
            color: #176b45;
        }

        .product-card {
            background: white;
            display: inline-block;
            width: 250px;
            padding: 25px;
            margin: 12px;
            border-radius: 12px;
            box-shadow: 0 3px 12px #00000012;
        }

        .product-card .emoji {
            font-size: 55px;
            margin-bottom: 15px;
        }

        .product-card h3 {
            margin-bottom: 10px;
        }

        .price {
            color: #176b45;
            font-weight: bold;
            margin-top: 12px;
        }

        footer {
            background: #176b45;
            color: white;
            text-align: center;
            padding: 20px;
            margin-top: 40px;
        }
    </style>
</head>

<body>

<header>
    <h2>SaveServe 🌱</h2>

    <nav>
        <a href="index.php">Home</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </nav>
</header>

<section class="hero">
    <h1>Save More, Waste Less!</h1>

    <p>
        Discover quality surplus products at amazing discounted prices.
        Shop smart and help reduce waste.
    </p>

    <button onclick="location.href='products.php'">
        Explore Products
    </button>
</section>

<section class="products">
    <h2>Why Choose SaveServe?</h2>

    <div class="product-card">
        <div class="emoji">💰</div>
        <h3>Save Money</h3>
        <p>Buy quality products at affordable prices.</p>
    </div>

    <div class="product-card">
        <div class="emoji">🌍</div>
        <h3>Reduce Waste</h3>
        <p>Give surplus products a second chance.</p>
    </div>

    <div class="product-card">
        <div class="emoji">🛍️</div>
        <h3>Easy Shopping</h3>
        <p>Discover products in one simple place.</p>
    </div>
</section>

<footer>
    <p>© 2026 SaveServe | Save More, Waste Less 🌱</p>
</footer>

</body>
</html>