<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli('localhost', 'root', '', 'tina_eatery');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch orders for the report
$sql = "
SELECT o.customer_name,
       GROUP_CONCAT(DISTINCT o.order_id ORDER BY o.order_id DESC) AS order_ids,
       GROUP_CONCAT(f.name SEPARATOR ', ') AS food_names,
       GROUP_CONCAT(oi.quantity SEPARATOR ', ') AS quantities,
       SUM(f.price * oi.quantity) AS subtotal,
       (SUM(f.price * oi.quantity) * 0.12) AS tax,
       (SUM(f.price * oi.quantity) * 1.12) AS total,
       MAX(o.status) AS status,
       MAX(o.created_at) AS created_at
FROM orders o
LEFT JOIN order_items oi ON o.order_id = oi.order_id
LEFT JOIN foods f ON oi.product_name = f.name
GROUP BY o.customer_name
ORDER BY MAX(o.order_id) DESC;
";

$result = $conn->query($sql);

if ($result->num_rows == 0) {
    die("No data available for export.");
}

// Create a CSV file and set headers
$filename = "sales_report.csv";
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="' . $filename . '"');

$output = fopen('php://output', 'w');

// Add CSV column headers
fputcsv($output, ['Customer Name', 'Order IDs', 'Food Names', 'Quantities', 'Subtotal', 'Tax (12%)', 'Total', 'Status', 'Created At']);

while ($row = $result->fetch_assoc()) {
    $createdAt = isset($row['created_at']) ? date('m/d/Y, h:i A', strtotime($row['created_at'])) : 'No Date';
    fputcsv($output, [
        $row['customer_name'],
        $row['order_ids'],
        $row['food_names'],
        $row['quantities'],
        number_format($row['subtotal'], 2),
        number_format($row['tax'], 2),
        number_format($row['total'], 2),
        $row['status'],
        $createdAt
    ]);
}

fclose($output);
$conn->close();
exit();
?>