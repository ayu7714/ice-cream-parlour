<?php 
$conn = new mysqli("localhost", "root", "", "frozen_bliss"); 
if ($conn->connect_error) { 
die("Connection failed: " . $conn->connect_error); 
} 
$name = $_POST['name']; 
$email = $_POST['email']; 
$phone = $_POST['phone']; 
$address = $_POST['address']; 
$sql = "INSERT INTO orders (customer_name, email, phone, address, 
order_date) VALUES (?, ?, ?, ?, ?)"; 
$stmt = $conn->prepare("INSERT INTO orders (customer_name, email, phone, 
address, order_date) VALUES (?, ?, ?, ?, ?)"); 
$stmt->bind_param("sssss", $name, $email, $phone, $address, 
$order_date); 
 
 
 
if ($stmt->execute()) { 
    $order_id = $stmt->insert_id; 
 
    $cartQuery = "SELECT item_id, item_name, price FROM cart_items"; 
    $cartResult = $conn->query($cartQuery); 
    while ($row = $cartResult->fetch_assoc()) { 
        $item_id = $row['item_id']; 
        $item_name = $row['item_name']; 
        $price = $row['price']; 
 
        $insertItem = $conn->prepare("INSERT INTO order_items (order_id, 
item_id, item_name, price) VALUES (?, ?, ?, ?)"); 
        $insertItem->bind_param("iisd", $order_id, $item_id, $item_name, 
$price); 
        $insertItem->execute(); 
    } 
    $conn->query("DELETE FROM cart_items"); 
   
  echo " 
    <div style=' 
      font-family: Arial, sans-serif; 
      background: #fff4f4; 
      text-align: center; 
      padding: 60px; 
    '> 
      <h1 style='color: green;'>Your order is placed successfully!</h1> 
      <a href='menu.php' style=' 
        margin-top: 20px; 
        display: inline-block; 
        padding: 12px 24px; 
        background-color: #ff69b4; 
        color: white; 
        text-decoration: none; 
        font-weight: bold; 
        border-radius: 5px; 
      '>Continue Shopping</a> 
    </div> 
    "; 
} else { 
    echo "<p style='color: red;'>Error placing order: " . $stmt->error . 
"</p>"; 
} 
$stmt->close(); 
$conn->close(); 
?> 