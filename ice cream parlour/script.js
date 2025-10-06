document.addEventListener("DOMContentLoaded", function () { 
  const button = document.getElementById("my-button-id"); 
  if (button) { 
 
    button.addEventListener("click", function () { 
      // Add your custom click logic here 
    }); 
  } 
 
  const contactForm = document.getElementById('contactForm'); 
  if (contactForm) { 
    contactForm.addEventListener('submit', function (e) { 
      e.preventDefault(); 
      document.getElementById('formMessage').textContent = 'Thank you! We will get back to you soon!'; 
      this.reset(); 
    }); 
  } 
 
  loadCart(); // only if you have this function defined elsewhere 
}); 
 
function addToCart(itemName, price) { 
  fetch('http://localhost/frozen_bliss/add_to_cart.php', { 
    method: 'POST', 
    headers: { 
      'Content-Type': 'application/x-www-form-urlencoded', 
    }, 
    body: `item_name=${encodeURIComponent(itemName)}&price=${price}` 
  }) 
  .then(response => response.text()) 
  .then(data => { 
    console.log('Server response:', data); 
    alert(data); 
  }) 
  .catch(error => console.error('Fetch error:', error)); 
} 