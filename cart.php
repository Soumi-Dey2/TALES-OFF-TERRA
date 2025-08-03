<?php
session_start();

// Add product to cart with quantity
if (isset($_POST['add_to_cart'])) {
    $qty = isset($_POST['quantity']) ? (int)$_POST['quantity'] : 1;

    $item = [
        'name' => $_POST['product_name'],
        'price' => $_POST['price'],
        'quantity' => $qty
    ];

    $found = false;
    foreach ($_SESSION['cart'] ?? [] as &$product) {
        if ($product['name'] === $item['name']) {
            $product['quantity'] += $item['quantity'];
            $found = true;
            break;
        }
    }

    if (!$found) {
        $_SESSION['cart'][] = $item;
    }
}

// Remove item
if (isset($_GET['remove'])) {
    foreach ($_SESSION['cart'] as $index => $product) {
        if ($product['name'] === $_GET['remove']) {
            unset($_SESSION['cart'][$index]);
        }
    }
    $_SESSION['cart'] = array_values($_SESSION['cart']); // reset index
}

// Total price
$total = 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Your Cart - Tales of Terra</title>
  <link rel="stylesheet" href="css/style.css">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to bottom right, #fff5f7, #ffe0f0);
      color: #333;
    }

    .top-bar {
      background: linear-gradient(to right, #ff9a9e, #fecfef);
      padding: 1rem;
      text-align: center;
      color: white;
      box-shadow: 0 3px 10px rgba(0, 0, 0, 0.1);
    }

    .logo h1 {
      font-size: 2.2rem;
      text-shadow: 1px 1px 5px #ff66a3;
    }

    nav ul {
      display: flex;
      justify-content: center;
      gap: 2rem;
      list-style: none;
      padding: 0.5rem;
    }

    nav a {
      color: white;
      font-weight: bold;
      text-decoration: none;
      padding: 0.3rem 0.6rem;
      border-radius: 8px;
      transition: 0.3s;
    }

    nav a:hover {
      background-color: rgba(255, 255, 255, 0.2);
    }

    .product-section {
      padding: 2rem;
      background: #fff0f5;
      min-height: 500px;
      text-align: center;
    }

    .product-section h2 {
      font-size: 2rem;
      color: #d63384;
      margin-bottom: 2rem;
    }

    .cart-table {
      width: 90%;
      margin: auto;
      border-collapse: collapse;
      border-radius: 15px;
      overflow: hidden;
      box-shadow: 0 5px 15px rgba(255, 105, 180, 0.3);
    }

    .cart-table th, .cart-table td {
      padding: 1rem;
      border: 1px solid #fcddec;
      background: #fffdfd;
      text-align: center;
    }

    .cart-table th {
      background: linear-gradient(to right, #ffb6c1, #ffa1d1);
      color: white;
      font-weight: bold;
    }

    .remove-link {
      color: crimson;
      font-size: 1.1rem;
      text-decoration: none;
    }

    .remove-link:hover {
      text-decoration: underline;
    }

    .checkout-btn {
      display: inline-block;
      background: linear-gradient(to right, #ff69b4, #ff85c1);
      color: white;
      font-weight: bold;
      padding: 0.8rem 1.8rem;
      border-radius: 30px;
      text-decoration: none;
      margin-top: 1.5rem;
      transition: 0.3s;
    }

    .checkout-btn:hover {
      background: #ff4fa3;
    }

    .empty-cart {
      text-align: center;
      padding: 4rem;
      color: #999;
      font-size: 1.2rem;
    }

    .footer {
      background: linear-gradient(to right, #ffb6c1, #ffc0cb);
      padding: 1rem;
      text-align: center;
      color: white;
      font-size: 0.9rem;
      margin-top: 2rem;
    }
  </style>
</head>
<body>

  <header class="top-bar">
    <div class="logo">
      <h1>🛒 Your Cart - Tales of Terra</h1>
    </div>
    <nav>
      <ul>
        <li><a href="index.php">🏠 Home</a></li>
        <li><a href="products.php">🛍️ Shop</a></li>
        <li><a href="cart.php">🧺 Cart</a></li>
      </ul>
    </nav>
  </header>

  <section class="product-section">
    <h2>🧺 Items in Your Cart</h2>

    <?php if (!empty($_SESSION['cart'])): ?>
      <table class="cart-table">
        <tr>
          <th>Product</th>
          <th>Price</th>
          <th>Qty</th>
          <th>Subtotal</th>
          <th>Action</th>
        </tr>

        <?php foreach ($_SESSION['cart'] as $item): ?>
          <tr>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td>₹<?= $item['price'] ?></td>
            <td><?= $item['quantity'] ?></td>
            <td>₹<?= $item['price'] * $item['quantity'] ?></td>
            <td><a class="remove-link" href="cart.php?remove=<?= urlencode($item['name']) ?>">❌ Remove</a></td>
          </tr>
          <?php $total += $item['price'] * $item['quantity']; ?>
        <?php endforeach; ?>
      </table>

      <div style="margin-top: 2rem;">
        <h3 style="color: #e83e8c;">Total Amount: ₹<?= $total ?></h3>
        <a href="checkout.php" class="checkout-btn">Proceed to Checkout</a>
      </div>
    <?php else: ?>
      <div class="empty-cart">
        <p>🧺 Your cart is currently empty.</p>
        <a href="products.php" class="checkout-btn">Browse Products</a>
      </div>
    <?php endif; ?>
  </section>

  <footer class="footer">
    <p>© 2025 Tales of Terra • Designed with ❤️ for Handmade Beauty</p>
  </footer>

</body>
</html>
