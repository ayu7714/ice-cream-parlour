<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Menu - Frozen Bliss</title>
  <link rel="stylesheet" href="ice2.css" />
</head>

<body>
  <header>
    <h1 style="font-family: 'Lucida Handwriting', Cursive; font-size: 3rem;">Menu ~</h1>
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
    <h2>Our Ice Cream Menu</h2>
    <div class="menu-items">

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

      <div class="item">
        <img src="https://i.pinimg.com/736x/30/4b/f6/304bf6dd091d68f9533ccc54003fac05.jpg" alt="Cookie ice cream sandwich">
        <h3>Cookie ice cream sandwich</h3>
        <p>Price: Rs.65</p>
        <div class="quantity-controls">
          <button type="button" onclick="decreaseQty(this)">−</button>
          <span class="qty">1</span>
          <button type="button" onclick="increaseQty(this)">+</button>
        </div>
        <button type="button" onclick="addToCart('Cookie ice cream sandwich', 65, this)">Add to Cart</button>
      </div>

      <div class="item">
        <img src="https://i.pinimg.com/736x/57/5b/26/575b26a7b24206a4692f9e9ddb1835d8.jpg" alt="Waffle ice cream sandwich">
        <h3>Waffle ice cream sandwich</h3>
        <p>Price: Rs.45</p>
        <div class="quantity-controls">
          <button type="button" onclick="decreaseQty(this)">−</button>
          <span class="qty">1</span>
          <button type="button" onclick="increaseQty(this)">+</button>
        </div>
        <button type="button" onclick="addToCart('Waffle ice cream sandwich', 45, this)">Add to Cart</button>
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

      <div class="item">
        <img src="https://i.pinimg.com/736x/70/3d/08/703d08f0728d1a7551854f8be6d0f963.jpg" alt="Mulberry Ice Cream">
        <h3>Mulberry Ice Cream(100ml)</h3>
        <p>Price: Rs.75</p>
        <div class="quantity-controls">
          <button type="button" onclick="decreaseQty(this)">−</button>
          <span class="qty">1</span>
          <button type="button" onclick="increaseQty(this)">+</button>
        </div>
        <button type="button" onclick="addToCart('Mulberry Ice Cream', 75, this)">Add to Cart</button>
      </div>

      <div class="item">
        <img src="https://i.pinimg.com/736x/3c/4e/6d/3c4e6d79f4525c4924f57b2db7e95433.jpg" alt="Banana sundae">
        <h3>Banana sundae</h3>
        <p>Price: Rs.130</p>
        <div class="quantity-controls">
          <button type="button" onclick="decreaseQty(this)">−</button>
          <span class="qty">1</span>
          <button type="button" onclick="increaseQty(this)">+</button>
        </div>
        <button type="button" onclick="addToCart('Banana sundae', 130, this)">Add to Cart</button>
      </div>

      <div class="item">
        <img src="https://i.pinimg.com/736x/f4/04/f0/f404f0157399d586cba8ff0852098908.jpg" alt="Strawberry Banana Split Sundae">
        <h3>Strawberry Banana Split Sundae</h3>
        <p>Price: Rs.172</p>
        <div class="quantity-controls">
          <button type="button" onclick="decreaseQty(this)">−</button>
          <span class="qty">1</span>
          <button type="button" onclick="increaseQty(this)">+</button>
        </div>
        <button type="button" onclick="addToCart('Strawberry Banana Split Sundae', 172, this)">Add to Cart</button>
      </div>

      <div class="item">
        <img src="https://i.pinimg.com/736x/4b/f5/fa/4bf5fa9e341c662d16759c60f7190a70.jpg" alt="Strawberry Ice Cream">
        <h3>Strawberry Ice Cream(100ml)</h3>
        <p>Price: Rs.70</p>
        <div class="quantity-controls">
          <button type="button" onclick="decreaseQty(this)">−</button>
          <span class="qty">1</span>
          <button type="button" onclick="increaseQty(this)">+</button>
        </div>
        <button type="button" onclick="addToCart('Strawberry Ice Cream', 70, this)">Add to Cart</button>
      </div>


    </div>
  </section>

  <footer>
    <p>&copy; 2025 Frozen Bliss. All rights reserved.</p>
  </footer>

  <script src="script.js"></script>

  <script>
    function increaseQty(button) {
      const qtySpan = button.parentElement.querySelector(".qty");
      qtySpan.innerText = parseInt(qtySpan.innerText) + 1;
    }

    function decreaseQty(button) {
      const qtySpan = button.parentElement.querySelector(".qty");
      let qty = parseInt(qtySpan.innerText);
      if (qty > 1) qtySpan.innerText = qty - 1;
    }

    let cartCount = 0;

    function addToCart(itemName, price, button) {
      const qty = parseInt(button.previousElementSibling.querySelector(".qty").innerText);
      cartCount += qty;
      fetch('add_to_cart.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: `item_name=${encodeURIComponent(itemName)}&price=${encodeURIComponent(price)}&quantity=${encodeURIComponent(qty)}`
      })
      .then(response => response.text())
      .then(data => {
        document.getElementById('cart-count').innerText = cartCount;
        alert(`${itemName} (x${qty}) added to cart!`);
      })
      .catch(error => { console.error('Error adding to cart:', error); });
    }
  </script>

</body>

</html>