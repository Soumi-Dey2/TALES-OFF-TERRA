<?php include 'product-data.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Shop - Tales of Terra</title>
  <link rel="stylesheet" href="productsstyle.css">
</head>
<body>
  <header>
    <h1>Tales of Terra</h1>
    <p>Handmade Jewelry Collections</p>
  </header>

  <section class="product-section">
    <h2>🌟 Our Handmade Collections</h2>
    <div class="product-grid">
      <?php
      foreach ($products as $product) {
        echo '
          <div class="product-card">
            <img src="' . $product["image"] . '" alt="' . $product["name"] . '">
            <h3>' . $product["name"] . '</h3>
            <p>Price: ₹' . $product["price"] . '</p>
            <form method="post" action="cart.php">
              <input type="hidden" name="product_name" value="' . $product["name"] . '">
              <input type="hidden" name="product_price" value="' . $product["price"] . '">
              <label>Qty:
                <input type="number" name="quantity" value="1" min="1">
              </label>
              <button type="submit" class="add-btn">Add to Cart</button>
            </form>
          </div>';
      }
      ?>
    </div>
  </section>
</body>
</html>