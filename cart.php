<?php
// cart.php
session_start();
if (!isset($_SESSION['sid'])) {
  $_SESSION['sid'] = session_id();
}
$sid = $_SESSION['sid'];

require __DIR__ . '/db.php';

/* Handle actions */
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $action = $_POST['action'] ?? '';

  if ($action === 'add') {
    $product_id = (int)($_POST['product_id'] ?? 0);
    $qty        = max(1, (int)($_POST['qty'] ?? 1));

    // Insert or increase qty if same product exists
    $pdo->beginTransaction();
    try {
      // Try update first
      $upd = $pdo->prepare("UPDATE cart_items SET qty = qty + :qty WHERE session_id = :sid AND product_id = :pid");
      $upd->execute([':qty'=>$qty, ':sid'=>$sid, ':pid'=>$product_id]);

      if ($upd->rowCount() === 0) {
        $ins = $pdo->prepare("INSERT INTO cart_items (session_id, product_id, qty) VALUES (:sid, :pid, :qty)");
        $ins->execute([':sid'=>$sid, ':pid'=>$product_id, ':qty'=>$qty]);
      }
      $pdo->commit();
    } catch (Exception $e) {
      $pdo->rollBack();
    }

    header("Location: cart.php");
    exit;
  }

  if ($action === 'update') {
    $item_id = (int)($_POST['item_id'] ?? 0);
    $qty     = max(1, (int)($_POST['qty'] ?? 1));
    $stmt = $pdo->prepare("UPDATE cart_items SET qty = :qty WHERE id = :id AND session_id = :sid");
    $stmt->execute([':qty'=>$qty, ':id'=>$item_id, ':sid'=>$sid]);
    header("Location: cart.php");
    exit;
  }

  if ($action === 'delete') {
    $item_id = (int)($_POST['item_id'] ?? 0);
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE id = :id AND session_id = :sid");
    $stmt->execute([':id'=>$item_id, ':sid'=>$sid]);
    header("Location: cart.php");
    exit;
  }

  if ($action === 'empty') {
    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE session_id = :sid");
    $stmt->execute([':sid'=>$sid]);
    header("Location: cart.php");
    exit;
  }
}

/* Read cart */
$sql = "
  SELECT ci.id AS item_id, ci.qty, p.id AS product_id, p.name, p.price, p.image_url,
         (p.price * ci.qty) AS line_total
  FROM cart_items ci
  JOIN products p ON p.id = ci.product_id
  WHERE ci.session_id = :sid
  ORDER BY ci.added_at DESC
";
$items = $pdo->prepare($sql);
$items->execute([':sid'=>$sid]);
$rows = $items->fetchAll();

$subtotal = 0;
foreach ($rows as $r) $subtotal += $r['line_total'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart</title>
  <link rel="stylesheet" href="shop.css">
  <style>
    .cart-wrapper{max-width:1000px;margin:60px auto;padding:20px;}
    .cart-row{display:grid;grid-template-columns:80px 1fr 120px 160px 120px;gap:12px;align-items:center;border-bottom:1px solid #eee;padding:12px 0;}
    .cart-head{font-weight:bold;border-bottom:2px solid #ddd;}
    .qty-input{width:70px;padding:6px;border:1px solid #ccc;border-radius:6px;}
    .cart-actions form{display:inline;}
    .cart-total{display:flex;justify-content:flex-end;margin-top:20px;font-size:1.2rem;}
    .btn{background:black;color:#fff;border:none;border-radius:8px;padding:8px 12px;cursor:pointer}
    .btn:hover{background:coral}
    .back-shop{margin-top:20px;display:inline-block}
  </style>
</head>
<body>
  <nav class="navbar">
    <div class="navdiv">
      <div class="logo"><a href="shop.php"> Shop</a></div>
      <input type="text" placeholder="Search" class="search">
      <ul>
        <li><a href="homepage.html">Home</a></li>
        <li><a href="shop.php">Shop</a></li>
        <li><a href="blog.html">Blog</a></li>
        <li><a href="about.html">About</a></li>
        <li><a href="contactus.html">Contact us</a></li>
      </ul>
    </div>
  </nav>

  <div class="cart-wrapper">
    <h2>Your Cart</h2>

    <?php if (empty($rows)): ?>
      <p>Your cart is empty.</p>
      <a href="shop.php" class="btn back-shop">← Back to Shop</a>
    <?php else: ?>
      <div class="cart-row cart-head">
        <div>Image</div>
        <div>Product</div>
        <div>Price</div>
        <div>Quantity</div>
        <div>Actions</div>
      </div>

      <?php foreach ($rows as $r): ?>
        <div class="cart-row">
          <div><img src="<?= htmlspecialchars($r['image_url']) ?>" alt="" width="70" height="70" style="border-radius:10px"></div>
          <div>
            <div style="font-weight:bold"><?= htmlspecialchars($r['name']) ?></div>
            <div>Line Total: <?= number_format($r['line_total'], 2) ?>৳</div>
          </div>
          <div><?= number_format($r['price'], 2) ?>৳</div>
          <div>
            <form action="cart.php" method="post">
              <input type="hidden" name="action" value="update">
              <input type="hidden" name="item_id" value="<?= (int)$r['item_id'] ?>">
              <input class="qty-input" type="number" name="qty" min="1" value="<?= (int)$r['qty'] ?>">
              <button type="submit" class="btn" style="margin-left:8px">Update</button>
            </form>
          </div>
          <div class="cart-actions">
            <form action="cart.php" method="post">
              <input type="hidden" name="action" value="delete">
              <input type="hidden" name="item_id" value="<?= (int)$r['item_id'] ?>">
              <button type="submit" class="btn">Remove</button>
            </form>
          </div>
        </div>
      <?php endforeach; ?>

      <div class="cart-total">
        <div><strong>Subtotal: <?= number_format($subtotal, 2) ?>৳</strong></div>
      </div>

      <div style="margin-top:16px">
        <form action="cart.php" method="post" style="display:inline">
          <input type="hidden" name="action" value="empty">
          <button type="submit" class="btn">Empty Cart</button>
        </form>
        <a href="shop.php" class="btn" style="margin-left:8px; text-decoration:none; display:inline-block;">Continue Shopping</a>
      </div>
    <?php endif; ?>
  </div>

    <footer>
        <div class="base">
            <div class="col1"> 
                <h3>About us</h3>
                <p>At ShopEase, we believe shopping should be simple,<br> secure, and satisfying. Our mission is to bring <br>you the latest trends, 
                    quality products, and unbeatable <br> prices — all in one place. Whether you're <br> looking for fashion, electronics, or everyday 
                    essentials, we've <br> got something for everyone. We are a team of <br> passionate people working to give you the best <br> online 
                    shopping experience with fast delivery, easy returns,<br> and friendly customer support. <br> Shop smart. Shop easy. Shop with ShopEase.</p> 
                    <div class="icons">
                        <span><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/6/6c/Facebook_Logo_2023.png/250px-Facebook_Logo_2023.png" alt="" height="50px" class="facebook"></span>
                        <span></span><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/a/a5/Instagram_icon.png/500px-Instagram_icon.png" alt="" height="50px" class="insta"></span>
                        <span></span><img src="https://upload.wikimedia.org/wikipedia/commons/thumb/6/6b/WhatsApp.svg/512px-WhatsApp.svg.png" alt="" height="50px" class="wp"></span>
                    </div>  
             </div>
            <div class="col2">
                <h3>Contact us</h3>
                <div class="email"><input type="text" placeholder="E-mail"></div>
                <div class="quarry"><input type="text" placeholder="Give us you're quarry"></div>

            </div>
            <div class="col3">
                
            </div>
        </div>
    </footer>
</body>
</html>
