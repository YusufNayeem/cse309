<?php
session_start();

// Initialize orders array if not exists
if (!isset($_SESSION['orders'])) {
    $_SESSION['orders'] = [];
}

// Remove item from cart
if (isset($_POST['remove'])) {
    foreach ($_SESSION['cart'] as $key => $item) {
        if ($item['id'] == $_POST['id']) {
            unset($_SESSION['cart'][$key]);
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']);
}

// Proceed order
if (isset($_POST['proceed'])) {
    if (!empty($_SESSION['cart'])) {
        // Save current cart as an order
        $_SESSION['orders'][] = $_SESSION['cart'];
        $_SESSION['cart'] = []; // Clear current cart
        $message = "Order has been processed successfully!";
    } else {
        $message = "Your cart is empty. Add items before proceeding.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cart</title>
    <link rel="stylesheet" href="shop.css">
</head>
<body>
    <div class="container_text">
        <h3>🛍 Your Shopping Cart</h3>
    </div>

    <?php if(isset($message)) echo "<p style='text-align:center;'>$message</p>"; ?>

    <?php if (!empty($_SESSION['cart'])): ?>
        <table border="1" cellpadding="10" style="margin:20px auto; width:80%; text-align:center;">
            <tr>
                <th>Item</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Total</th>
                <th>Action</th>
            </tr>
            <?php $grand_total = 0; ?>
            <?php foreach ($_SESSION['cart'] as $item): ?>
                <?php $total = $item['price'] * $item['quantity']; ?>
                <?php $grand_total += $total; ?>
                <tr>
                    <td><?= $item['name'] ?></td>
                    <td><?= $item['price'] ?>৳</td>
                    <td><?= $item['quantity'] ?></td>
                    <td><?= $total ?>৳</td>
                    <td>
                        <form method="POST">
                            <input type="hidden" name="id" value="<?= $item['id'] ?>">
                            <button type="submit" name="remove">❌ Remove</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
        </table>
        <h3 style="text-align:center;">Grand Total: <?= $grand_total ?>৳</h3>

        <!-- Proceed button -->
        <form method="POST" style="text-align:center; margin-top:20px;">
            <button type="submit" name="proceed">✅ Proceed Order</button>
        </form>
    <?php else: ?>
        <p style="text-align:center;">Your cart is empty</p>
    <?php endif; ?>

    <!-- Show all processed orders -->
    <h3 style="text-align:center; margin-top:30px;">Total Orders Processed: <?= count($_SESSION['orders']) ?></h3>

    <?php if(!empty($_SESSION['orders'])): ?>
        <?php foreach($_SESSION['orders'] as $index => $order): ?>
            <h4 style="text-align:center;">Order #<?= $index + 1 ?></h4>
            <table border="1" cellpadding="10" style="margin:10px auto; width:70%; text-align:center;">
                <tr>
                    <th>Item</th>
                    <th>Price</th>
                    <th>Quantity</th>
                    <th>Total</th>
                </tr>
                <?php $order_total = 0; ?>
                <?php foreach($order as $item): ?>
                    <?php $total = $item['price'] * $item['quantity']; ?>
                    <?php $order_total += $total; ?>
                    <tr>
                        <td><?= $item['name'] ?></td>
                        <td><?= $item['price'] ?>৳</td>
                        <td><?= $item['quantity'] ?></td>
                        <td><?= $total ?>৳</td>
                    </tr>
                <?php endforeach; ?>
                <tr>
                    <th colspan="3">Order Total</th>
                    <th><?= $order_total ?>৳</th>
                </tr>
            </table>
        <?php endforeach; ?>
    <?php endif; ?>
</body>
</html>
