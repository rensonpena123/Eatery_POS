<?php
declare(strict_types=1);

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "tina_eatery";

// Create a new connection to the database
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

error_reporting(E_ALL);
ini_set('display_errors', '1');

// Start a transaction to prevent race conditions
$conn->begin_transaction(MYSQLI_TRANS_START_READ_WRITE);

// Retrieve form data
$customer_name = trim($_POST['customer_name'] ?? 'Walk-in');
$subtotal = (float)($_POST['subtotal'] ?? 0);
$tax = (float)($_POST['tax'] ?? 0);
$total = (float)($_POST['total'] ?? 0);

$product_names = $_POST['product_name'] ?? [];
$quantities = $_POST['quantity'] ?? [];
$prices = $_POST['price'] ?? [];

// Validate form data
if (empty($product_names) || empty($quantities) || empty($prices)) {
    die("Invalid order data provided.");
}

if (count($product_names) !== count($quantities) || count($quantities) !== count($prices)) {
    die("Mismatch in the number of products, quantities, and prices.");
}

// Step 1: Insert the main order into the orders table
$insertOrderStmt = $conn->prepare(
    "INSERT INTO orders (customer_name, status, subtotal, tax, total, created_at) 
    VALUES (?, 'Pending', ?, ?, ?, NOW())"
);

$insertOrderStmt->bind_param("sddd", $customer_name, $subtotal, $tax, $total);
$insertOrderStmt->execute();
$orderId = $insertOrderStmt->insert_id; // Get the ID of the inserted order
$insertOrderStmt->close();

// Step 2: Insert order items into the order_items table
$insertItemStmt = $conn->prepare(
    "INSERT INTO order_items (order_id, product_name, quantity, price) 
    VALUES (?, ?, ?, ?)"
);

foreach ($product_names as $index => $product_name) {
    $quantity = (int)$quantities[$index];
    $price = (float)$prices[$index];
    
    $insertItemStmt->bind_param("ssdi", $orderId, $product_name, $quantity, $price);
    $insertItemStmt->execute();
}

// Close the item insert statement
$insertItemStmt->close();

// Step 3: Commit the transaction
$conn->commit();

// Close the connection
$conn->close();

// Response back to client
echo "Order #{$orderId} placed successfully for {$customer_name}. Total: ₱{$total}";

// Optional: After response, client can redirect or take further actions
?>
