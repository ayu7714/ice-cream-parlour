<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Checkout - Frozen Bliss</title>
  <link rel="stylesheet" href="ice2.css" />
</head>
<body>
  <header>
    <div class="logo-heading">
      <h1 style="font-family: 'Lucida Handwriting', Cursive; font-size: 3rem;">Checkout</h1>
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

  <main style="max-width:720px;margin:40px auto;padding:20px;">
    <h2 style="text-align:center;">Place your order</h2>
    <form action="payment.php" method="post" style="display:flex;flex-direction:column;gap:12px;">
      <label for="name">Full Name:</label>
      <input type="text" name="name" id="name" required />

      <label for="email">Email:</label>
      <input type="email" name="email" id="email" required />

      <label for="phone">Phone Number:</label>
      <input type="tel" name="phone" id="phone" required />

      <label for="address">Address:</label>
      <input type="text" name="address" id="address" required />

      <div style="text-align:center; margin-top:10px;">
        <button type="submit" style="background-color:#ff69b4;color:#fff;padding:10px 20px;border-radius:6px;border:none;">Confirm</button>
      </div>
    </form>
  </main>

  <footer>
    <p style="text-align:center;">&copy; 2025 Frozen Bliss. All rights reserved.</p>
  </footer>
</body>
</html>