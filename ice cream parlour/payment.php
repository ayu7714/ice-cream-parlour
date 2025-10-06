<?php
// payment.php

$amount = 0.00;

if (isset($_GET['amount'])) {
    $amount = floatval($_GET['amount']);
    if ($amount <= 0) {
        $amount = 0.00;
    }
} else {
    // No amount specified, redirect back to cart
    header('Location: cart.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Ice Cream Payment</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #fff8f0;
      margin: 0;
      padding: 0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
    }
    .payment-container {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
      padding: 2rem;
      max-width: 400px;
      width: 100%;
    }
    h1 {
      text-align: center;
      color: #d14f4f;
      margin-bottom: 1.5rem;
    }
    label {
      display: block;
      margin-bottom: 0.4rem;
      color: #444;
      font-weight: 600;
    }
    input, .amount-display {
      width: 100%;
      padding: 0.5rem 0.6rem;
      margin-bottom: 1.2rem;
      border: 1.5px solid #d14f4f;
      border-radius: 6px;
      font-size: 1rem;
      transition: border-color 0.3s;
      box-sizing: border-box;
    }
    input:focus {
      outline: none;
      border-color: #ff7b7b;
      box-shadow: 0 0 6px #ff7b7baa;
    }
    .amount-display {
      background: #f9f9f9;
      color: #d14f4f;
      font-weight: 700;
      text-align: center;
      user-select: none;
      cursor: default;
    }
    button {
      background-color: #d14f4f;
      border: none;
      color: white;
      padding: 0.8rem;
      font-size: 1.1rem;
      width: 100%;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }
    button:hover {
      background-color: #ff7b7b;
    }
  </style>
</head>
<body>
  <div class="payment-container">
    <h1>Ice Cream Payment</h1>
    <form action="receipt.php" method="POST" id="paymentForm">

      <label for="amount">Amount (Rs):</label>
      <div class="amount-display">₹ <?php echo number_format($amount, 2); ?></div>
      <input type="hidden" name="amount" value="<?php echo number_format($amount, 2, '.', ''); ?>" />

      <label for="name">Full Name</label>
      <input type="text" id="name" name="name" placeholder="Your full name" required />

      <label for="email">Email Address</label>
      <input type="email" id="email" name="email" placeholder="you@example.com" required />

      <label for="card">Credit Card Number</label>
      <input type="text" id="card" name="card" placeholder="1234 5678 9012 3456" pattern="\d{13,16}" maxlength="16" required />

      <label for="expiry">Expiry Date</label>
      <input type="month" id="expiry" name="expiry" required />

      <label for="cvv">CVV</label>
      <input type="text" id="cvv" name="cvv" placeholder="123" pattern="\d{3}" maxlength="3" required />

      <button type="submit">Pay Now</button>
    </form>
  </div>
</body>
</html>
