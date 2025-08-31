<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$conn = new mysqli('localhost', 'root', '', 'tina_eatery');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch orders grouped by customer
$sql = "
SELECT o.customer_name,
       GROUP_CONCAT(DISTINCT o.order_id ORDER BY o.order_id DESC) AS order_ids,
       GROUP_CONCAT(f.name SEPARATOR ', ') AS food_names,  -- Rename to food_names
       GROUP_CONCAT(oi.quantity SEPARATOR ', ') AS quantities,
       SUM(f.price * oi.quantity) AS subtotal,  -- Use price from foods table
       (SUM(f.price * oi.quantity) * 0.12) AS tax,
       (SUM(f.price * oi.quantity) * 1.12) AS total,
       MAX(o.status) AS status,
       MAX(o.created_at) AS created_at
FROM orders o
LEFT JOIN order_items oi ON o.order_id = oi.order_id
LEFT JOIN foods f ON oi.product_name = f.name  -- Join with foods table using product_name
GROUP BY o.customer_name
ORDER BY MAX(o.order_id) DESC;
";

$result = $conn->query($sql);
if (!$result) {
    die("Query failed: " . $conn->error);
}

$customerOrders = [];

while ($row = $result->fetch_assoc()) {
    $customerOrders[] = $row;
}

$conn->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Orders - Tina's Eatery POS</title>
    <link rel="stylesheet" href="orders.css" />
    <link rel="stylesheet" href="/MIDTERMPROJECT/navigation.css" />
</head>

<body>
    <div class="pos-container">
        <aside class="sidebar">
            <h2>Tina's Eatery</h2>
            <nav>
                <a class="navbutton" href="/MIDTERMPROJECT/home/favorites/favorites.php">
                    <button>HOME</button>
                </a>
                <a class="navbutton" href="/MIDTERMPROJECT/orders/orders.php">
                    <button>ORDERS</button>
                </a>
                <a class="navbutton" href="/MIDTERMPROJECT/settings/settings.php">
                    <button>SETTINGS</button>
                </a>
            </nav>
        </aside>

        <main class="main-section">
            <div class="top-bar">
                <h2>Orders</h2>
                <button class="generate-report" onclick="generateReport()">Generate Sales Report</button>
            </div>

            <div class="filter-buttons">
                <button class="filter active" data-filter="all">All</button>
                <button class="filter" data-filter="process">On Process</button>
                <button class="filter" data-filter="completed">Completed</button>
            </div>

            <div class="orders-grid">
                <?php
                if (empty($customerOrders)) {
                    echo "<p>No orders found.</p>";
                } else {
                    foreach ($customerOrders as $order) {
                        $status = htmlspecialchars($order['status']);
                        $customerName = htmlspecialchars($order['customer_name']);
                        $orderIds = htmlspecialchars($order['order_ids']);
                        $datetime = isset($order['created_at']) ? date('m/d/Y, h:i A', strtotime($order['created_at'])) : 'No Date';

                        $subtotal = $order['subtotal'];
                        $tax = $order['tax'];
                        $total = $order['total'];
                        ?>
                        <div class="order-card">
                            <div class="order-header">
                                <h3><?= $customerName ?></h3>
                                <span class="status <?= strtolower($status) ?>">
                                    <?= ($status == 'Completed') ? 'Completed' : 'On-Process' ?>
                                    <!-- Change Ready to Completed -->
                                </span>
                            </div>
                            <p><strong>ORDER ID(s): <?= $orderIds ?></strong></p>
                            <p><?= $datetime ?></p>
                            <hr>
                            <div class="order-items">
                                <?php
                                $productNames = explode(", ", $order['food_names']);  // Change to food_names
                                $quantities = explode(",", $order['quantities']);

                                foreach ($productNames as $index => $productName) {
                                    $quantity = isset($quantities[$index]) ? intval($quantities[$index]) : 1;
                                    echo '<div class="item-row">' . $quantity . "x " . htmlspecialchars(trim($productName)) . '</div>';
                                }
                                ?>
                            </div>

                            <hr>
                            <div class="order-summary">
                                <div>Subtotal: <strong>₱<?= number_format($subtotal, 2) ?></strong></div>
                                <div>Tax (12%): <strong>₱<?= number_format($tax, 2) ?></strong></div>
                                <div>Total: <strong>₱<?= number_format($total, 2) ?></strong></div>
                            </div>

                            <div class="order-actions">
                                <button class="details" data-id="<?= htmlspecialchars($orderIds) ?>">See Details</button>

                                <?php if (strtolower($status) !== 'completed'): ?>
                                    <button class="pay" onclick="payBill('<?= htmlspecialchars($orderIds) ?>')">Pay Bills</button>
                                <?php endif; ?>
                            </div>


                            <!-- Add a section to display the receipt -->
                            <div id="receiptSection" style="display:none;"></div>

                        </div>
                        <?php
                    }
                }
                ?>
            </div>
        </main>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", function () {

            function generateReport() {
                window.location.href = "/MIDTERMPROJECT/orders/generate_report.php";
            }

            // PAY BILL HANDLER
            document.querySelectorAll(".pay").forEach(button => {
                button.addEventListener("click", function () {
                    let orderIds = this.closest(".order-card").querySelector(".details").getAttribute("data-id");

                    if (confirm("Are you sure you want to pay this bill?")) {
                        fetch(`/MIDTERMPROJECT/orders/pay_bill.php?id=${encodeURIComponent(orderIds)}`, {
                            method: "GET",
                            headers: { "Accept": "application/json" }
                        })
                            .then(response => response.json())
                            .then(data => {
                                if (data.success) {
                                    alert("Payment successful! Order marked as Completed.");
                                    let orderCard = this.closest(".order-card");
                                    let statusElement = orderCard.querySelector(".status");
                                    if (statusElement) {
                                        statusElement.textContent = "Completed";
                                        statusElement.classList.remove("on-process");
                                        statusElement.classList.add("completed");
                                    }
                                    this.style.display = "none";
                                } else {
                                    alert("Payment failed: " + data.error);
                                }
                            })
                            .catch(error => alert("Error processing payment: " + error));
                    }
                });
            });

            // ORDER FILTER HANDLER
            let currentFilter = localStorage.getItem("orderFilter") || "all";

            function setActiveFilter(filter) {
                localStorage.setItem("orderFilter", filter);

                document.querySelectorAll(".filter").forEach(btn => btn.classList.remove("active"));

                let activeButton = document.querySelector(`.filter[data-filter="${filter}"]`);
                if (activeButton) {
                    activeButton.classList.add("active");
                }

                let orders = document.querySelectorAll(".order-card");
                orders.forEach(order => {
                    let status = order.querySelector(".status").textContent.trim().toLowerCase();
                    if (filter === "all" || (filter === "process" && status === "on-process") || (filter === "completed" && status === "completed")) {
                        order.style.display = "block";
                    } else {
                        order.style.display = "none";
                    }
                });
            }

            document.querySelector(".generate-report").addEventListener("click", function () {
                window.location.href = "/MIDTERMPROJECT/orders/generate_report.php";
            });

            setActiveFilter(currentFilter);

            document.querySelectorAll(".filter").forEach(btn => {
                btn.addEventListener("click", function () {
                    setActiveFilter(this.getAttribute("data-filter"));
                });
            });

            // SEE DETAILS HANDLER
            document.querySelectorAll(".details").forEach(button => {
                button.addEventListener("click", function () {
                    let orderCard = this.closest(".order-card");
                    let customerName = orderCard.querySelector("h3").textContent;
                    let orderIds = orderCard.querySelector("p strong").textContent;
                    let datetime = orderCard.querySelector("p:nth-of-type(2)").textContent;
                    let items = Array.from(orderCard.querySelectorAll(".item-row")).map(item => item.textContent).join("\n");
                    let subtotal = orderCard.querySelector(".order-summary div:nth-child(1) strong").textContent;
                    let tax = orderCard.querySelector(".order-summary div:nth-child(2) strong").textContent;
                    let total = orderCard.querySelector(".order-summary div:nth-child(3) strong").textContent;

                    let orderSummary = `Customer: ${customerName}\n${orderIds}\nDate: ${datetime}\n\nItems:\n${items}\n\nSubtotal: ${subtotal}\nTax: ${tax}\nTotal: ${total}`;

                    alert(orderSummary);
                });
            });
        });
    </script>


</body>

</html>