<?php
session_start();

if (empty($_SESSION['cart'])) {
    header("Location: cart.php");
    exit();
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['quantity'];
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Checkout - Tales of Terra</title>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: linear-gradient(to bottom, #ffb6c1, #ffc0cb);
      color: #333;
    }
    .top-bar {
  background: linear-gradient(to right, #ff9a9e, #fad0c4, #fbc2eb);
  color: white;
  text-align: center;
  padding: 1rem 0;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}
.logo {
  display: flex;
  align-items: center;
  font-size: 30px;
  font-weight: bold;
  gap: 10px;
  color: #693434;
}

.logo img {
  width: 90px;
  height: 90px;
  border-radius: 50%;
  border: 3px solid #ffc107;
}

.logo span {
  font-weight: 900;
  font-size: 30px;
  background: linear-gradient(45deg, #f9d423, #ff4e50, #fbc2eb, #a1c4fd);
  -webkit-background-clip: text;
  color: transparent;
}

.logo h1 {
  font-size: 2.5rem;
  color: #fff;
  text-shadow: 1px 1px 4px #ff6f91;
}
    .checkout-form {
  max-width: 500px;
  margin: auto;
  display: flex;
  flex-direction: column;
  gap: 1rem;
  padding: 2rem;
  background:rgb(231, 165, 186);
  border-radius: 10px;
  box-shadow: 2px 2px 10px #eeafaf;
}

.checkout-form label {
  font-weight: bold;
}

.checkout-form input[type="text"],
.checkout-form textarea {
  padding: 0.6rem;
  border: 1px solid #ddabab;
  border-radius: 8px;
  resize: vertical;
}

.checkout-form input[type="submit"] {
  background:linear-gradient(to right, #f6d365, #fda085);
  color: rgb(58, 24, 24);
  padding: 0.8rem;
  border: none;
  border-radius: 25px;
  font-weight: bold;
  cursor: pointer;
}
    </style>
</head>
<body>
  <header class="top-bar">
    <div class="logo">
      <img src="photos/WhatsApp Image 2025-05-21 at 20.54.32_87e2b8a4.jpg" alt="Tales of Terra Logo">
      <h1>Tales of Terra</h1><br><br>
      <p>Sparkle with the Story of Nature – Handmade with Love</p>
    </div>
  </header>

  <section class="product-section">
    <h2>Customer Details</h2>
    <form action="thankyou.php" method="post" class="checkout-form">
      <label>Name:</label>
      <input type="text" name="customer_name" required>

      <label>Shipping Address:</label>
      <textarea name="address" required></textarea>

      <label>Phone Number:</label>
      <input type="text" name="phone" required>

      <label>Special Notes:</label>
      <textarea name="notes" placeholder="Add any gift message, instructions..."></textarea>

      <h3>Order Total: ₹<?= $total ?></h3>
      <input type="hidden" name="total" value="<?= $total ?>">
      <input type="submit" value="Place Order">
    </form>
  </section>

  <footer class="footer">
    <p>© 2025 Tales of Terra</p>
  </footer>
</body>
</html>
