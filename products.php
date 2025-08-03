<!DOCTYPE html>
<html>
<head>
  <title>Shop - Tales of Terra</title>
  <link rel="stylesheet" href="productsstyle.css">
</head>
<body>
  <header class="top-bar">
    <div class="logo">
      <img src="photos/WhatsApp Image 2025-05-21 at 20.54.32_87e2b8a4.jpg" alt="Tales of Terra Logo">
      <h1> Tales of Terra</h1>
    </div>
  </header>

 <section class="product-section">
    <h2>🌟 Our Handmade Collections</h2>
    <div class="product-grid">
    <?php
      $products = [
        [ "name" => "Elegant Necklace", "price" => 189, "image" => "photos/necklace1.jpeg", "category" => "Necklaces" ],
        [ "name" => "Stylish Ring", "price" => 49, "image" => "photos/images (13).jpeg", "category" => "Rings" ],
        [ "name" => "Bridal Haldi Set", "price" => 399, "image" => "photos/haldi1.jpeg", "category" => "Haldi-set" ],
        [ "name" => "Traditional Bangles", "price" => 149, "image" => "photos/bangle1.jpeg", "category" => "Bangles" ],
        [ "name" => "Cute Earrings", "price" => 99, "image" => "photos/earring1.jpeg", "category" => "Earrings" ],
        [ "name" => "Golden Bracelet", "price" => 129, "image" => "photos/braslet1.jpeg", "category" => "Bracelets" ],
        ["name" => "Elegant Necklace","price" => 189,"image" => "photos/necklace1.jpeg","category" => "Necklaces"],
        ["name" => "Rings","price" => 49,"image" => "photos/images (2).jpeg","category" => "Rings"],
        [ "name" => "Rings","price" => 49,"image" => "photos/images _1.jpeg","category" => "Rings"],
        ["name" => "Rings","price" => 49,"image" => "photos/download.jpeg","category" => "Rings"],
        ["name" => "Rings","price" => 149,"image" => "photos/images (3).jpeg","category" => "Rings"],
  [
    'name' => 'Rings',
    'price' => 149,
    'image' => 'photos/download (9).jpeg',
    'category' => 'Rings',
  ],
  [
    'name' => 'Rings(5)',
    'price' => 99,
    'image' => 'photos/download (8).jpeg',
    'category' => 'Rings',
  ],
  [
    'name' => 'Rings',
    'price' => 49,
    'image' => 'photos/download (5).jpeg',
    'category' => 'Rings',
  ],
  [
    'name' => 'Rings',
    'price' => 99,
    'image' => 'photos/download (3).jpeg',
    'category' => 'Rings',
  ],
  [
    'name' => 'Rings',
    'price' => 59,
    'image' => 'photos/download (1).jpeg',
    'category' => 'Rings',
  ],
  [
    'name' => 'Rings',
    'price' => 99,
    'image' => 'photos/download (2).jpeg',
    'category' => 'Rings',
  ],
  [
    'name' => 'Rings',
    'price' => 59,
    'image' => 'photos/download (4).jpeg',
    'category' => 'Rings',
  ],
  [
    'name' => 'Rings',
    'price' => 59,
    'image' => 'photos/download (6).jpeg',
    'category' => 'Rings',
  ],
  [
    'name' => 'Rings',
    'price' => 59,
    'image' => 'photos/download (7).jpeg',
    'category' => 'Rings',
  ],
  [
    'name' => 'Haldi-set',
    'price' => 399,
    'image' => 'photos/images (4).jpeg',
    'category' => 'Haldi-set',
  ],
  [
    'name' => 'Haldi-set',
    'price' => 179,
    'image' => 'photos/images (5).jpeg',
    'category' => 'Haldi-set',
  ],
  [
    'name' => 'Haldi-set',
    'price' => 179,
    'image' => 'photos/images (6).jpeg',
    'category' => 'Haldi-set',
  ],
  [
    'name' => 'Haldi-set',
    'price' => 199,
    'image' => 'photos/images (7).jpeg',
    'category' => 'Haldi-set',
  ],
  [
    'name' => 'Haldi-set',
    'price' => 299,
    'image' => 'photos/images (8).jpeg',
    'category' => 'Haldi-set',
  ],
  [
    'name' => 'Haldi-set',
    'price' => 299,
    'image' => 'photos/haldi(2).jpeg',
    'category' => 'Haldi-set',
  ],
  [
    'name' => 'Haldi-set',
    'price' => 389,
    'image' => 'photos/haldi(3).jpeg',
    'category' => 'Haldi-set',
  ],
  [
    'name' => 'Haldi-set',
    'price' => 299,
    'image' => 'photos/haldi(4).jpeg',
    'category' => 'Haldi-set',
  ],
  [
    'name' => 'Haldi-set',
    'price' => 299,
    'image' => 'photos/haldi(5).jpeg',
    'category' => 'Haldi-set',
  ],
  [
    'name' => 'Haldi-set',
    'price' => 199,
    'image' => 'photos/haldi(6).jpeg',
    'category' => 'Haldi-set',
  ],
  [
    'name' => 'Haldi-set',
    'price' => 449,
    'image' => 'photos/haldi(7).jpeg',
    'category' => 'Haldi-set',
  ],
  [
    'name' => 'Rings',
    'price' => 149,
    'image' => 'photos/images (9).jpeg',
    'category' => 'Rings',
  ],
  [
    'name' => 'Rings',
    'price' => 149,
    'image' => 'photos/images (10).jpeg',
    'category' => 'Rings',
  ],
  [
    'name' => 'Rings(5)',
    'price' => 99,
    'image' => 'photos/images (11).jpeg',
    'category' => 'Rings',
  ],
  [
    'name' => 'Rings',
    'price' => 199,
    'image' => 'photos/images (12).jpeg',
    'category' => 'Rings',
  ],
  [
    'name' => 'Rings(2)',
    'price' => 299,
    'image' => 'photos/images.jpeg',
    'category' => 'Rings',
  ],
  [
    'name' => 'Rings',
    'price' => 159,
    'image' => 'photos/tdj0j_512.jpg',
    'category' => 'Rings',
  ],
  [
    'name' => 'Bangles(10)',
    'price' => 99,
    'image' => 'photos/bangle1.jpeg',
    'category' => 'Bangles',
  ],
  [
    'name' => 'Bangles(12)',
    'price' => 149,
    'image' => 'photos/bangle(2).jpg',
    'category' => 'Bangles',
  ],
  [
    'name' => 'Bangles(6)',
    'price' => 199,
    'image' => 'photos/bangle(3).jpeg',
    'category' => 'Bangles',
  ],
  [
    'name' => 'Bangles(2)',
    'price' => 99,
    'image' => 'photos/bangle(4).jpeg',
    'category' => 'Bangles',
  ],
  [
    'name' => 'Bangles(4)',
    'price' => 99,
    'image' => 'photos/bangle(5).jpeg',
    'category' => 'Bangles',
  ],
  [
    'name' => 'Bangles(7)',
    'price' => 199,
    'image' => 'photos/bangle(6).jpeg',
    'category' => 'Bangles',
  ],
  [
    'name' => 'Bangles(2)',
    'price' => 120,
    'image' => 'photos/bangle(7).jpeg',
    'category' => 'Bangles',
  ],
  [
    'name' => 'Bangles(10)',
    'price' => 129,
    'image' => 'photos/bangle(8).jpeg',
    'category' => 'Bangles',
  ],
  [
    'name' => 'Bangles(2)',
    'price' => 229,
    'image' => 'photos/bangle(9).jpeg',
    'category' => 'Bangles',
  ],
  [
    'name' => 'Bangles(2)',
    'price' => 239,
    'image' => 'photos/bangle(10).jpeg',
    'category' => 'Bangles',
  ],
  [
    'name' => 'Earrings',
    'price' => 99,
    'image' => 'photos/earring1.jpeg',
    'category' => 'Earrings',
  ],
  [
    'name' => 'Earrings',
    'price' => 99,
    'image' => 'photos/earring(2).jpeg',
    'category' => 'Earrings',
  ],
  [
    'name' => 'Earrings',
    'price' => 99,
    'image' => 'photos/earring(3).jpeg',
    'category' => 'Earrings',
  ],
  [
    'name' => 'Earrings',
    'price' => 199,
    'image' => 'photos/earring(5).jpeg',
    'category' => 'Earrings',
  ],
  [
    'name' => 'Earrings',
    'price' => 149,
    'image' => 'photos/earring(4).jpeg',
    'category' => 'Earrings',
  ],
  [
    'name' => 'Earrings',
    'price' => 59,
    'image' => 'photos/earring(6).jpeg',
    'category' => 'Earrings',
  ],
  [
    'name' => 'Earrings',
    'price' => 59,
    'image' => 'photos/earring(7).jpeg',
    'category' => 'Earrings',
  ],
  [
    'name' => 'Earrings',
    'price' => 99,
    'image' => 'photos/earring(8).jpeg',
    'category' => 'Earrings',
  ],
  [
    'name' => 'Earrings',
    'price' => 59,
    'image' => 'photos/earring(9).jpeg',
    'category' => 'Earrings',
  ],
  [
    'name' => 'Earrings',
    'price' => 139,
    'image' => 'photos/earring(10).jpeg',
    'category' => 'Earrings',
  ],
  [
    'name' => 'Earrings',
    'price' => 99,
    'image' => 'photos/earring(11).jpeg',
    'category' => 'Earrings',
  ],
  [
    'name' => 'Earrings',
    'price' => 179,
    'image' => 'photos/earring(12).jpeg',
    'category' => 'Earrings',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 149,
    'image' => 'photos/necklace(1).jpeg',
    'category' => 'Necklaces',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 149,
    'image' => 'photos/necklace(2).jpeg',
    'category' => 'Necklaces',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 149,
    'image' => 'photos/necklace(3).jpeg',
    'category' => 'Necklaces',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 159,
    'image' => 'photos/necklace(4).jpeg',
    'category' => 'Necklaces',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 299,
    'image' => 'photos/necklace(5).jpeg',
    'category' => 'Necklaces',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 149,
    'image' => 'photos/necklace(6).jpeg',
    'category' => 'Necklaces',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 189,
    'image' => 'photos/necklace(7).jpeg',
    'category' => 'Necklaces',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 149,
    'image' => 'photos/necklace(9).jpeg',
    'category' => 'Necklaces',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 149,
    'image' => 'photos/necklace(10).jpeg',
    'category' => 'Necklaces',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 249,
    'image' => 'photos/set(1).jpeg',
    'category' => 'All-in-One',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 349,
    'image' => 'photos/set(2).jpeg',
    'category' => 'All-in-One',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 249,
    'image' => 'photos/set(3).jpeg',
    'category' => 'All-in-One',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 299,
    'image' => 'photos/set(4).jpeg',
    'category' => 'All-in-One',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 249,
    'image' => 'photos/set(5).jpeg',
    'category' => 'All-in-One',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 249,
    'image' => 'photos/set(6).jpeg',
    'category' => 'All-in-One',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 349,
    'image' => 'photos/set(7).jpeg',
    'category' => 'All-in-One',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 299,
    'image' => 'photos/set(8).jpeg',
    'category' => 'All-in-One',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 299,
    'image' => 'photos/set(9).jpeg',
    'category' => 'All-in-One',
  ],
  [
    'name' => 'Elegant Necklace',
    'price' => 499,
    'image' => 'photos/set(10).jpeg',
    'category' => 'All-in-One',
  ],
  [
    'name' => 'Bracelets(2)',
    'price' => 349,
    'image' => 'photos/braslet1.jpeg',
    'category' => 'Bracelets',
  ],
  [
    'name' => 'Bracelets',
    'price' => 349,
    'image' => 'photos/braslet(2).jpeg',
    'category' => 'Bracelets',
  ],
  [
    'name' => 'Bracelets',
    'price' => 349,
    'image' => 'photos/braslet(3).jpeg',
    'category' => 'Bracelets',
  ],
  [
    'name' => 'Bracelets',
    'price' => 349,
    'image' => 'photos/braslet(4).jpeg',
    'category' => 'Bracelets',
  ],
  [
    'name' => 'Bracelets(2)',
    'price' => 349,
    'image' => 'photos/braslet(5).jpeg',
    'category' => 'Bracelets',
  ],
  [
    'name' => 'Bracelets(2)',
    'price' => 349,
    'image' => 'photos/braslet(6).jpeg',
    'category' => 'Bracelets',
  ],
  [
    'name' => 'Bracelets(2)',
    'price' => 349,
    'image' => 'photos/braslet(7).jpeg',
    'category' => 'Bracelets',
  ],
  [
    'name' => 'Bracelets',
    'price' => 349,
    'image' => 'photos/braslet(8).jpeg',
    'category' => 'Bracelets',
  ],
  [
    'name' => 'Bracelets',
    'price' => 349,
    'image' => 'photos/braslet(9).jpeg',
    'category' => 'Bracelets',
  ],
  [
    'name' => 'Bracelets',
    'price' => 349,
    'image' => 'photos/braslet(10).jpeg',
    'category' => 'Bracelets',
  ],
  [
    'name' => 'Bracelets(2)',
    'price' => 349,
    'image' => 'photos/braslet(11).jpeg',
    'category' => 'Bracelets',
  ],
  [
    'name' => 'Bracelets',
    'price' => 349,
    'image' => 'photos/braslet(12).jpeg',
    'category' => 'Bracelets',
  ],
  [
    'name' => 'Maangtikka',
    'price' => 349,
    'image' => 'photos/mangtika(1).jpeg',
    'category' => 'Maangtikka',
  ],
  [
    'name' => 'Maangtikka',
    'price' => 349,
    'image' => 'photos/mangtika(2).jpeg',
    'category' => 'Maangtikka',
  ],
  [
    'name' => 'Maangtikka',
    'price' => 349,
    'image' => 'photos/mangtika(3).jpeg',
    'category' => 'Maangtikka',
  ],
  [
    'name' => 'Maangtikka',
    'price' => 349,
    'image' => 'photos/mangtika(4).jpeg',
    'category' => 'Maangtikka',
  ],
  [
    'name' => 'Maangtikka',
    'price' => 349,
    'image' => 'photos/mangtika(5).jpeg',
    'category' => 'Maangtikka',
  ],
  [
    'name' => 'Maangtikka',
    'price' => 349,
    'image' => 'photos/mangtika(7).jpeg',
    'category' => 'Maangtikka',
  ],
  [
    'name' => 'Maangtikka',
    'price' => 349,
    'image' => 'photos/mangtika(8).jpeg',
    'category' => 'Maangtikka',
  ],
  [
    'name' => 'Maangtikka',
    'price' => 349,
    'image' => 'photos/mangtika(9).jpeg',
    'category' => 'Maangtikka',
  ],
  [
    'name' => 'Maangtikka',
    'price' => 349,
    'image' => 'photos/mangtika(10).jpeg',
    'category' => 'Maangtikka',
  ],
  [
    'name' => 'Maangtikka',
    'price' => 349,
    'image' => 'photos/mangtike(11).jpeg',
    'category' => 'Maangtikka',
  ],
  [
    'name' => 'Maangtikka',
    'price' => 349,
    'image' => 'photos/mangtika(12).jpeg',
    'category' => 'Maangtikka',
  ],
  [
    'name' => 'Maangtikka',
    'price' => 349,
    'image' => 'photos/mangtika(13).jpeg',
    'category' => 'Maangtikka',
  ],
  [
    'name' => 'Anklets',
    'price' => 349,
    'image' => 'photos/anklet(1).jpeg',
    'category' => 'Anklets',
  ],
  [
    'name' => 'Anklets',
    'price' => 349,
    'image' => 'photos/anklet(2).jpeg',
    'category' => 'Anklets',
  ],
  [
    'name' => 'Anklets',
    'price' => 349,
    'image' => 'photos/anklet(3).jpeg',
    'category' => 'Anklets',
  ],
  [
    'name' => 'Anklets',
    'price' => 349,
    'image' => 'photos/anklet(4).jpeg',
    'category' => 'Anklets',
  ],
  [
    'name' => 'Anklets',
    'price' => 349,
    'image' => 'photos/anklet(5).jpeg',
    'category' => 'Anklets',
  ],
  [
    'name' => 'Anklets',
    'price' => 349,
    'image' => 'photos/anklet(6).jpeg',
    'category' => 'Anklets',
  ],
  [
    'name' => 'Anklets',
    'price' => 349,
    'image' => 'photos/anklet(7).jpeg',
    'category' => 'Anklets',
  ],
  [
    'name' => 'Anklets',
    'price' => 349,
    'image' => 'photos/anklet(8).jpeg',
    'category' => 'Anklets',
  ],
  [
    'name' => 'Anklets',
    'price' => 349,
    'image' => 'photos/anklet(9).jpeg',
    'category' => 'Anklets',
  ],
  [
    'name' => 'Anklets',
    'price' => 349,
    'image' => 'photos/anklet(10).jpeg',
    'category' => 'Anklets',
  ],
  [
    'name' => 'Kamarbandh',
    'price' => 349,
    'image' => 'photos/komor1.jpeg',
    'category' => 'Kamarbandh',
  ],
  [
    'name' => 'Kamarbandh',
    'price' => 349,
    'image' => 'photos/komor2.jpeg',
    'category' => 'Kamarbandh',
  ],
  [
    'name' => 'Kamarbandh',
    'price' => 349,
    'image' => 'photos/komor3.jpeg',
    'category' => 'Kamarbandh',
  ],
  [
    'name' => 'Kamarbandh',
    'price' => 349,
    'image' => 'photos/komor4.jpeg',
    'category' => 'Kamarbandh',
  ],
  [
    'name' => 'Kamarbandh',
    'price' => 349,
    'image' => 'photos/komor5.jpeg',
    'category' => 'Kamarbandh',
  ],
  [
    'name' => 'Kamarbandh',
    'price' => 349,
    'image' => 'photos/komor6.jpeg',
    'category' => 'Kamarbandh',
  ],
  [
    'name' => 'Kamarbandh',
    'price' => 349,
    'image' => 'photos/komor7.jpeg',
    'category' => 'Kamarbandh',
  ],
  [
    'name' => 'Kamarbandh',
    'price' => 349,
    'image' => 'photos/komor9.jpeg',
    'category' => 'Kamarbandh',
  ],
  [
    'name' => 'Kamarbandh',
    'price' => 349,
    'image' => 'photos/komor10.jpg',
    'category' => 'Kamarbandh',
  ],
  [
    'name' => 'Toe Rings',
    'price' => 59,
    'image' => 'photos/toe(1).jpeg',
    'category' => 'Toe Rings',
  ],
  [
    'name' => 'Toe Rings',
    'price' => 59,
    'image' => 'photos/toe(2).jpeg',
    'category' => 'Toe Rings',
  ],
      ];

     
      foreach ($products as $p) {
        echo '<div class="product-card">';
        echo '<img src="' . $p['image'] . '" alt="' . $p['name'] . '">';
        echo '<h3>' . $p['name'] . '</h3>';
        echo '<p>Price: ₹' . $p['price'] . '</p>';
        echo '<form method="post" action="cart.php">';
        echo '<input type="hidden" name="product_name" value="' . $p['name'] . '">';
        echo '<input type="hidden" name="price" value="' . $p['price'] . '">';
        echo '<div class="qty-box">';
        echo '<label for="qty">Qty:</label>';
        echo '<input type="number" name="quantity" value="1" min="1">';
        echo '</div>';
        echo '<input type="submit" name="add_to_cart" value="Add to Cart">';
        echo '</form>';
        echo '</div>';
      }
      ?>
    </div>
  </section>

  <footer class="footer">
    <p>© 2025 Tales of Terra. All rights reserved.</p>
  </footer>
</body>
</html>
