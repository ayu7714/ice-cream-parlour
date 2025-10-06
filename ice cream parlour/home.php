<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Frozen Bliss Ice Cream Parlour</title>
  <link rel="stylesheet" href="ice2.css" />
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

  <section class="hero">
    <h2>Welcome to Frozen Bliss!</h2>
    <p>Serving happiness in every scoop!</p>
  </section>

  <section class="flavors">
    <h2>Some of our specialties~</h2>

    <div class="slider-container">
      <button class="slide-btn left" onclick="slideLeft()">&#10094;</button>

      <div class="flavor-list" id="flavorSlider">
        <div class="flavor-card">
          <img src="https://i.pinimg.com/736x/a6/7c/2a/a67c2a946c838c035c5ba2a084726781.jpg" alt="Sundae">
        </div>

        <div class="flavor-card">
          <img src="https://i.pinimg.com/736x/2f/4b/35/2f4b356b320ea228741d39697f421c1f.jpg" alt="Swirl">
        </div>

        <div class="flavor-card">
          <img src="https://i.pinimg.com/736x/b5/01/5e/b5015ee8f6132c0dda19ab0dce160fc6.jpg" alt="Slush">
        </div>

        <div class="flavor-card">
          <img src="https://i.pinimg.com/736x/0b/6b/ab/0b6babfb8f42f3e67b70ef2b243b48a5.jpg" alt="Scoops">
        </div>

        <div class="flavor-card">
          <img src="https://i.pinimg.com/736x/e5/33/94/e53394163be400de7a4e00f5771cf7bc.jpg" alt="Float">
        </div>
      </div>

      <button class="slide-btn right" onclick="slideRight()">&#10095;</button>
    </div>
  </section>

  <footer>
    <p>&copy; 2025 Frozen Bliss. All rights reserved.</p>
  </footer>

  <script>
    // Lightweight slider helpers (optional)
    function slideLeft() {
      const s = document.getElementById('flavorSlider');
      s.scrollBy({ left: -420, behavior: 'smooth' });
    }
    function slideRight() {
      const s = document.getElementById('flavorSlider');
      s.scrollBy({ left: 420, behavior: 'smooth' });
    }
  </script>

</body>
</html>