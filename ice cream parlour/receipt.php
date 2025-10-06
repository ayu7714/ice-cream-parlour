<?php
// receipt.php

function clean_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = clean_input($_POST['name'] ?? '');
    $email = clean_input($_POST['email'] ?? '');
    $amount = floatval($_POST['amount'] ?? 0);
    $card = clean_input($_POST['card'] ?? '');
    $expiry = clean_input($_POST['expiry'] ?? '');
    $cvv = clean_input($_POST['cvv'] ?? '');

    if (!$name || !$email || !$amount || !$card || !$expiry || !$cvv) {
        die('Invalid data received. Please go back and try again.');
    }

    // Mask card number except last 4 digits
    $masked_card = str_repeat('*', max(0, strlen($card) - 4)) . substr($card, -4);

} else {
    header('Location: payment.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Payment Receipt</title>
  <style>
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #fff8f0;
      display: flex;
      justify-content: center;
      align-items: center;
      min-height: 100vh;
      margin: 0;
      padding: 1rem;
    }
    .receipt-container {
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 8px 16px rgba(0,0,0,0.1);
      max-width: 450px;
      width: 100%;
      padding: 2rem;
      color: #333;
    }
    h1 {
      text-align: center;
      color: #d14f4f;
      margin-bottom: 1.5rem;
    }
    .receipt-detail {
      margin-bottom: 1rem;
      font-size: 1.1rem;
    }
    .total {
      font-weight: 700;
      font-size: 1.3rem;
      color: #d14f4f;
      margin-top: 1.5rem;
      text-align: center;
    }
    .thank-you {
      text-align: center;
      margin-top: 2rem;
      font-size: 1.2rem;
      font-weight: 600;
      color: green;
    }
  </style>
</head>
<body>
  <div class="receipt-container">
    <h1>Payment Receipt</h1>

    <div class="receipt-detail"><strong>Name:</strong> <?php echo $name; ?></div>
    <div class="receipt-detail"><strong>Email:</strong> <?php echo $email; ?></div>

    <div class="receipt-detail"><strong>Amount Paid:</strong> Rs. <?php echo number_format($amount, 2); ?></div>

    <div class="receipt-detail"><strong>Credit Card:</strong> <?php echo $masked_card; ?></div>
    <div class="receipt-detail"><strong>Expiry Date:</strong> <?php echo $expiry; ?></div>

    <div class="total">Total Paid: Rs. <?php echo number_format($amount, 2); ?></div>

    <p class="thank-you">Thank you for your purchase! 🍦</p>
  </div>
</body>
</html>
