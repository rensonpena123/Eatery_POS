<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

header('Content-Type: application/json');

$conn = new mysqli('localhost', 'root', '', 'tina_eatery');

if ($conn->connect_error) {
    die(json_encode(["success" => false, "error" => "Connection failed: " . $conn->connect_error]));
}

if (!isset($_GET['id']) || empty($_GET['id'])) {
    die(json_encode(["success" => false, "error" => "Order ID is missing"]));
}

$orderIds = explode(',', $_GET['id']); // Convert to an array
$sanitizedIds = array_map('intval', $orderIds); // Ensure IDs are integers
$idList = implode(',', $sanitizedIds); // Convert back to a sanitized string

$sql = "UPDATE orders SET status='Completed' WHERE order_id IN ($idList)";

if ($conn->query($sql) === TRUE) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "error" => $conn->error]);
}

$conn->close();
?>
