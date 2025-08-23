<?php
session_start();

// Handle add to cart
if (isset($_POST['add_to_cart'])) {
    $item = [
        'id' => $_POST['id'],
        'name' => $_POST['name'],
        'price' => $_POST['price'],
        'quantity' => 1
    ];

    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    $found = false;
    foreach ($_SESSION['cart'] as &$cart_item) {
        if ($cart_item['id'] == $item['id']) {
            $cart_item['quantity']++;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $_SESSION['cart'][] = $item;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Shop</title>
    <link rel="stylesheet" href="shop.css">
</head>
<body>
    <nav class="navbar">
        <div class="navdiv">
            <div class="logo"><a href="#"> Shop</a></div>
            <input type="text" placeholder="Search" class="search">
            <ul>
                <li><a href="homepage.html">Home</a></li>
                <li><a href="shop.php">Shop</a></li>
                <li><a href="blog.html">Blog</a></li>
                <li><a href="about.html">About</a></li>
                <li><a href="contactus.html">Contact us</a></li>
                <button class="login" onclick="document.location='my.html'">Login</button>
                <button class="login" onclick="document.location='signup.html'">Sign up</button>
            </ul>
        </div>
    </nav>

    <section id="featured">
        <div class="container_text">
            <h3>Our Featured</h3>
            <hr>
            <p>These are the products You definitely gonna like it</p>
        </div>

        <div class="rowa">
            <div class="product">
                <img src="https://static.nike.com/a/images/t_PDP_936_v1/f_auto,q_auto:eco/a13c263c-12b7-499f-9f77-848cd0600cf4/NIKE+INTERACT+RUN.png" height="300px" width="300px">
                <h5>Nike Sports Shoe</h5>
                <h4>15000৳</h4>
                <form method="POST">
                    <input type="hidden" name="id" value="1">
                    <input type="hidden" name="name" value="Nike Sports Shoe">
                    <input type="hidden" name="price" value="15000">
                    <button type="submit" name="add_to_cart">Buy Now</button>
                </form>
            </div>

            <div class="product">
                <img src="https://cdn.shopify.com/s/files/1/0721/9897/9877/files/YA1264232-1_24b09015-3c14-4648-821d-29ca8d51c713.jpg?v=1733845662" height="300px" width="300px">
                <h5>Gucci G-Timeless Quartz</h5>
                <h4>50000৳</h4>
                <form method="POST">
                    <input type="hidden" name="id" value="2">
                    <input type="hidden" name="name" value="Gucci G-Timeless Quartz">
                    <input type="hidden" name="price" value="50000">
                    <button type="submit" name="add_to_cart">Buy Now</button>
                </form>
            </div>
        </div>

        <div style="margin-top:30px; text-align:center;">
            <a href="cart.php" class="cart-btn">🛒 Go to Cart (<?= isset($_SESSION['cart']) ? count($_SESSION['cart']) : 0; ?>)</a>
        </div>
    </section>
</body>
</html>
