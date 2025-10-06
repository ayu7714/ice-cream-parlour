<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Your Cart - Frozen Bliss</title>
  <link rel="stylesheet" href="ice2.css" />
  <style>
    /* small page-specific tweaks that complement ice2.css */
    .cart { margin-top: 40px; }
    .cart-items {
      background: #fff;
      width: 80%;
      max-width: 720px;
      margin: 0 auto;
      text-align: left;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 10px rgba(0,0,0,0.08);
    }
    .cart-items ul { list-style-type: none; padding: 0; margin: 0; }
    .cart-items li { padding: 8px 0; border-bottom: 1px solid #eee; }
    .buy-now {
      display: inline-block;
      margin-top: 20px;
      background-color: #ff69b4;
      color: white;
      font-size: 1rem;
      padding: 10px 20px;
      border: none;
      border-radius: 5px;
      cursor: pointer;
      text-decoration: none;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo-heading">
      <h1 style="font-family: 'Lucida Handwriting', Cursive; font-size: 2.2rem; margin:0;">Your Cart~</h1>
    </div>
    <nav>
      <ul>
        <li><a href="home.php">Home</a></li>
        <li><a href="menu.php">Menu</a></li>
        <li><a href="cart.php">Cart</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="about.php">About</a></li>
      </ul>
    </nav>
  </header>

  <section class="cart">
    <h2 style="text-align:center">Cart Items</h2>
    <div class="cart-items">
      <?php
        // Connect to database
        $conn = new mysqli("localhost", "root", "", "frozen_bliss");
        if ($conn->connect_error) {
          die("Connection failed: " . $conn->connect_error);
        }

        $total = 0; // Initialize total

        $sql = "SELECT item_name, price FROM cart_items";
        $result = $conn->query($sql);

        if ($result && $result->num_rows > 0) {
          echo "<ul>";
          while ($row = $result->fetch_assoc()) {
            echo "<li>" . htmlspecialchars($row['item_name']) . " - Rs." . number_format($row['price'], 2) . "</li>";
            $total += $row['price'];
          }
          echo "</ul>";
          echo "<p style='text-align:center;'><strong>Total: Rs." . number_format($total, 2) . "</strong></p>";
        } else {
          echo "<p>Your cart is empty.</p>";
        }

        $conn->close();
      ?>
    </div>

    <div style="text-align:center;">
      <?php if ($total > 0): ?>
        <form action="payment.php" method="get" style="display:inline-block; margin-top:10px;">
          <input type="hidden" name="amount" value="<?php echo htmlspecialchars(number_format($total, 2, '.', '')); ?>">
          <button type="submit" class="buy-now">Buy Now</button>
        </form>
      <?php endif; ?>
    </div>
  </section>

  <footer>
    <p style="text-align:center;">&copy; 2025 Frozen Bliss. All rights reserved.</p>
  </footer>
</body>
</html>
