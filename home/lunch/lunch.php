<?php
// Define the range of food IDs you want to display
$start_id = 37;  // Change this to the starting food_id
$end_id = 48;   // Change this to the ending food_id

// Fetch food items from the database within the specified range
$conn = new mysqli("localhost", "root", "", "tina_eatery"); // Update database credentials if needed
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM foods WHERE food_id BETWEEN $start_id AND $end_id";
$result = $conn->query($sql);

$food_items = [];
if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $food_items[] = $row;
    }
}

$conn->close();
?>


<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Tina's Eatery POS</title>
    <link rel="stylesheet" href="lunch.css" />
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
          <input type="text" placeholder="Search products..." />
         
        </div>

        <div class="menu-tabs">
            <a href="/MIDTERMPROJECT/home/favorites/favorites.php"><button>Favorites</button></a>
            <a href="/MIDTERMPROJECT/home/starters/starters.php"><button>Starters</button></a>
            <a href="/MIDTERMPROJECT/home/breakfast/breakfast.php"><button>Breakfast</button></a>
            <a href="/MIDTERMPROJECT/home/lunch/lunch.php"><button class="active" >Lunch</button></a>
            <a href="/MIDTERMPROJECT/home/dinner/dinner.php"><button>Dinner</button></a>
            <a href="/MIDTERMPROJECT/home/deserts/deserts.php"><button>Deserts</button></a>
            <a href="/MIDTERMPROJECT/home/beverages/beverages.php"><button>Beverages</button></a>
        </div>

        <div class="product-grid">
                <?php foreach ($food_items as $item): ?>
                    <div class="product-card" onclick="addToOrder('<?= htmlspecialchars($item['name']) ?>', <?= $item['price'] ?>)">
                        <img src="/MIDTERMPROJECT/assets/<?= strtolower(str_replace(' ', '-', $item['name'])) ?>.jpg" 
                             alt="<?= htmlspecialchars($item['name']) ?>" 
                             style="cursor: pointer;" />
                        <p><?= htmlspecialchars($item['name']) ?></p>
                        <span>₱<?= number_format($item['price'], 2) ?></span>
                    </div>
                <?php endforeach; ?>
            </div>
      </main>

      <!-- Add Customer Modal -->
      <div id="customer-modal" class="modal">
        <div class="modal-content">
          <span class="close" onclick="closeModal()">&times;</span>
          <h2>Add Customer</h2>
          <input
            type="text"
            id="customer-name"
            placeholder="Enter customer name"
          />
          <button onclick="saveCustomer()">Add Customer</button>
        </div>
      </div>

      <!-- Updated Order Section (Right Side) -->
      <section class="order-section">
        <div class="add-customer">
          <button id = "add-customer-btn">+ Add Customer</button>
        </div>

        <!-- Customer Name Display -->
        <div class="customer-name" id="customer-display" style="display: none">
            <strong>Customer:</strong> <span id="customer-info"></span>
        </div>

        <div class="order-items" id="order-items"></div>

        <div class="order-summary">
          <div>Subtotal: <span id="subtotal">₱0.00</span></div>
          <div>Tax (12%): <span id="tax">₱0.00</span></div>
          <div class="total">Payable Amount: <span id="total">₱0.00</span></div>
        </div>

        <div class="order-actions">
          <button class="hold">Hold Order</button>
          <button class="cancel" onclick="cancelOrder()">Cancel Order</button>
          <button class="proceed" onclick="proceedOrder()">Proceed</button>
        </div>
      </section>

      <!-- JavaScript for Dynamic Order Handling -->
      <script src="/MIDTERMPROJECT/bill.js"></script>
    </div>
  </body>
</html>
