<?php 
if ($_SERVER["REQUEST_METHOD"] == "POST") { 
    $item = $_POST['item_name']; 
    $price = $_POST['price']; 
    $qty = $_POST['quantity']; 
    $conn = new mysqli("localhost", "root", "", "frozen_bliss"); 
    if ($conn->connect_error) { 
        die("Connection failed: " . $conn->connect_error); 
    } 
    $stmt = $conn->prepare("INSERT INTO cart_items (item_name, price) 
VALUES (?, ?)"); 
    for ($i = 0; $i < $qty; $i++) { 
        $stmt->bind_param("sd", $item, $price); 
        $stmt->execute(); 
} 
echo "Added $qty x $item to cart!"; 
$stmt->close(); 
$conn->close(); 
} 