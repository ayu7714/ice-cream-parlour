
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
      <h2>Sandwiches</h2>
      <div class="menu-items">
        <div class="item">
          <img src="https://i.pinimg.com/736x/30/4b/f6/304bf6dd091d68f9533ccc54003fac05.jpg" alt="Cookie sandwich">
          <h3>Cookie Ice Cream Sandwich</h3>
          <p>Price: Rs.65</p>
          <div class="quantity-controls">
            <button type="button" onclick="decreaseQty(this)">−</button>
            <span class="qty">1</span>
            <button type="button" onclick="increaseQty(this)">+</button>
          </div>
          <button type="button" onclick="addToCart('Cookie Ice Cream Sandwich', 65, this)">Add to Cart</button>
        </div>
      </div>
    </section>

    <footer>
      <p>&copy; 2025 Frozen Bliss. All rights reserved.</p>
    </footer>

    <script>
      function increaseQty(btn) { const qty = btn.parentElement.querySelector('.qty'); qty.innerText = parseInt(qty.innerText||'1')+1; }
      function decreaseQty(btn) { const qty = btn.parentElement.querySelector('.qty'); qty.innerText = Math.max(1, parseInt(qty.innerText||'1')-1); }
      function addToCart(name, price, btn) { const quantity = parseInt(btn.parentElement.querySelector('.qty').innerText||'1'); fetch('add_to_cart.php', { method:'POST', headers:{'Content-Type':'application/x-www-form-urlencoded'}, body:`item_name=${encodeURIComponent(name)}&price=${encodeURIComponent(price)}&quantity=${encodeURIComponent(quantity)}`}).then(()=>alert('Added to cart')); }
    </script>
  </body>
  </html>