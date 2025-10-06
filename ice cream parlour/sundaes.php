<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Menu - Frozen Bliss</title>
  <link rel="stylesheet" href="ice2.css" />
</head>
<style>
  .dessert-slider {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 1rem;
    margin: 2rem 0;
  }

  .dessert-category {
    text-decoration: none;
    background-color: #f9c4d2;
    padding: 10px 20px;
    border-radius: 20px;
    color: #333;
    font-weight: bold;
    transition: background-color 0.3s ease;
  }

  .dessert-category:hover {
    background-color: #f4a0b6;
  }
</style>


<body>
  <header>
    <h1 style="font-family: 'Lucida Handwriting', Cursive; font-size: 3rem;">Frozen Bliss</h1>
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
    <h2>Sundaes</h2>
    <div class="menu-items">
      
      <!-- Item 1 -->
      <div class="item">
        <img src="https://i.pinimg.com/736x/72/00/6c/72006c461e58d5e3b3ef89fbf15d3bb6.jpg" alt="Strawberry Sundae">
        <h3>Strawberry Sundae</h3>
        <p>Price: Rs.90</p>
        <div class="quantity-controls">
          <button type="button" onclick="decreaseQty(this)">−</button>
          <span class="qty">1</span>
          <button type="button" onclick="increaseQty(this)">+</button>
        </div>
        <button type="button" onclick="addToCart('Strawberry Sundae', 90, this)">Add to Cart</button>
      </div>

      <!-- Item 2 -->
      <div class="item">
        <img src="https://i.pinimg.com/736x/3c/4e/6d/3c4e6d79f4525c4924f57b2db7e95433.jpg" alt="Banana Sundae">
        <h3>Banana Sundae</h3>
        <p>Price: Rs.140</p>
        <div class="quantity-controls">
          <button type="button" onclick="decreaseQty(this)">−</button>
          <span class="qty">1</span>
          <button type="button" onclick="increaseQty(this)">+</button>
        </div>
        <button type="button" onclick="addToCart('Banana Sundae', 140, this)">Add to Cart</button>
      </div>

      <!-- Item 3 -->
      <div class="item">
        <img src="https://i.pinimg.com/736x/f4/04/f0/f404f0157399d586cba8ff0852098908.jpg" alt="Strawberry Banana Split">
        <h3>Strawberry Banana Split</h3>
        <p>Price: Rs.172</p>
        <div class="quantity-controls">
          <button type="button" onclick="decreaseQty(this)">−</button>
          <span class="qty">1</span>
          <button type="button" onclick="increaseQty(this)">+</button>
        </div>
        <button type="button" onclick="addToCart('Strawberry Banana Split', 172, this)">Add to Cart</button>
      </div>

    </div>
  </section>

  <footer>
    <p>&copy; 2025 Frozen Bliss. All rights reserved.</p>
  </footer>

  <script>
    function increaseQty(btn) {
      const qty = btn.parentElement.querySelector('.qty');
      qty.innerText = parseInt(qty.innerText || '1', 10) + 1;
    }

    function decreaseQty(btn) {
      const qty = btn.parentElement.querySelector('.qty');
      const newQty = Math.max(1, parseInt(qty.innerText || '1', 10) - 1);
      qty.innerText = newQty;
    }

    function addToCart(name, price, btn) {
      const qty = btn.parentElement.querySelector('.qty');
      const quantity = parseInt(qty.innerText || '1', 10);
      fetch('add_to_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `item_name=${encodeURIComponent(name)}&price=${encodeURIComponent(price)}&quantity=${encodeURIComponent(quantity)}`
      }).then(r => r.text()).then(() => {
        alert('Added to cart');
      });
    }
  </script>
</body>
</html>
