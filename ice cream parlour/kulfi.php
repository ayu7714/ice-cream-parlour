<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Kulfi - Frozen Bliss</title>
  <link rel="stylesheet" href="ice2.css" />
  <script src="script.js" defer></script>
</head>
<body>
  <header>
    <div class="logo-heading">
      
      <h1 style="font-family: 'Lucida Handwriting', Cursive; font-size: 3rem;">Frozen Bliss</h1>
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
  <div class="dessert-slider">
    <a class="dessert-category" href="sundaes.php">Sundaes</a>
    <a class="dessert-category" href="kulfi.php">Kulfi</a>
    <a class="dessert-category" href="sandwiches.php">Sandwiches</a>
    <a class="dessert-category" href="scoops.php">Scoops</a>
    <a class="dessert-category" href="popsicles.php">Popsicles</a>
  </div>
  <section class="menu">
    <h2>Kulfi</h2>
    <div class="menu-items">
      <div class="item">
        <img src="https://i.pinimg.com/736x/47/2b/ec/472bec04a3f09c34ac51ed79c4aec411.jpg" alt="Rose-milk kulfi">
        <h3>Rose-milk Kulfi</h3>
        <p>Price: Rs.30</p>
        <div class="quantity-controls">
          <button type="button" onclick="decreaseQty(this)">−</button>
          <span class="qty">1</span>
          <button type="button" onclick="increaseQty(this)">+</button>
        </div>
        <button type="button" onclick="addToCart('Rose-milk kulfi', 30, this)">Add to Cart</button>
      </div>

      <div class="item">
        <img src="https://i.pinimg.com/736x/b2/dd/17/b2dd171703128543ffd02dbf2bccc14a.jpg" alt="Rabri Kulfi">
        <h3>Rabri Kulfi</h3>
        <p>Price: Rs.35</p>
        <div class="quantity-controls">
          <button type="button" onclick="decreaseQty(this)">−</button>
          <span class="qty">1</span>
          <button type="button" onclick="increaseQty(this)">+</button>
        </div>
        <button type="button" onclick="addToCart('Rabri Kulfi', 35, this)">Add to Cart</button>
      </div>

      <div class="item">
        <img src="https://i.pinimg.com/736x/ca/03/07/ca03075a20a9b716b4ccfc43fb20908e.jpg" alt="Pista Kulfi">
        <h3>Pista Kulfi</h3>
        <p>Price: Rs.50</p>
        <div class="quantity-controls">
          <button type="button" onclick="decreaseQty(this)">−</button>
          <span class="qty">1</span>
          <button type="button" onclick="increaseQty(this)">+</button>
        </div>
        <button type="button" onclick="addToCart('Pista Kulfi', 50, this)">Add to Cart</button>
      </div>

      <div class="item">
        <img src="https://i.pinimg.com/736x/15/50/b1/1550b10474cf67dd88121ec119f970a1.jpg" alt="Mango Kulfi">
        <h3>Mango Kulfi</h3>
        <p>Price: Rs.25</p>
        <div class="quantity-controls">
          <button type="button" onclick="decreaseQty(this)">−</button>
          <span class="qty">1</span>
          <button type="button" onclick="increaseQty(this)">+</button>
        </div>
        <button type="button" onclick="addToCart('Mango Kulfi', 25, this)">Add to Cart</button>
      </div>
    </div>
  </section>

  <footer>
    <p>&copy; 2025 Frozen Bliss. All rights reserved.</p>
  </footer>

</body>
</html>
