<?php
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || empty($_SESSION['cart'])) {
    header("Location: index.php");
    exit();
}

$customer_name = htmlspecialchars($_POST['customer_name']);
$address = htmlspecialchars($_POST['address']);
$phone = htmlspecialchars($_POST['phone']);
$notes = htmlspecialchars($_POST['notes']);
$original_total = $_POST['total'];

$cart = $_SESSION['cart'];

// --- Offers Logic ---
$total_items = 0;
foreach ($cart as $item) {
    $total_items += $item['quantity'];
}

// Apply Buy 2 Get 1 Free (1 free for every 2 paid)
$free_items = floor($total_items / 3);

// 20% off (for first order or assumed condition)
$discount = 0.2 * $original_total;

// Free Gift on ₹999+
$gift = ($original_total >= 999) ? "🎁 Surprise Handmade Gift Included!" : "No Gift";

// Final amount after discount
$final_amount = $original_total - $discount;
?>

<!DOCTYPE html>
<html>
<head>
  <title>Thank You - Tales of Terra</title>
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
  .product-section ul {
     background: linear-gradient(to right, #f6d365, #fda085);
  list-style: square inside;
  padding: 1rem;
  text-align: left;
  max-width: 600px;
  margin: auto;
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
      <h1>🎀 Thank You for Your Order!</h1>
    </div>
  </header>

  <section class="product-section">
    <h2>Order Summary</h2>
    <p><strong>Name:</strong> <?= $customer_name ?></p>
    <p><strong>Address:</strong> <?= nl2br($address) ?></p>
    <p><strong>Phone:</strong> <?= $phone ?></p>
    <p><strong>Notes:</strong> <?= nl2br($notes) ?></p>

    <h3>Items Ordered:</h3>
    <ul>
      <?php foreach ($cart as $item): ?>
        <li><?= $item['name'] ?> - Qty: <?= $item['quantity'] ?> | ₹<?= $item['price'] * $item['quantity'] ?></li>
      <?php endforeach; ?>
    </ul>

    <h3>Offers Applied:</h3>
    <ul>
      <li>✅ Buy 2 Get 1 Free: <?= $free_items ?> item(s)</li>
      <li>✅ 20% First Order Discount: ₹<?= number_format($discount, 2) ?></li>
      <li><?= $gift ?></li>
    </ul>

    <h2>Final Amount Payable: ₹<?= number_format($final_amount, 2) ?></h2>

    <p style="margin-top:2rem;">We’ll ship your order soon. You’ll receive an SMS on <strong><?= $phone ?></strong>.</p>
  </section>

  <footer class="footer">
    <p>Thank you for shopping with Tales of Terra! 🌸</p>
  </footer>

<?php
// Clear the cart after order
unset($_SESSION['cart']);
?>
</body>
</html>
