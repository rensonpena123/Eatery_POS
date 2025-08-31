let orderItems = [];
let subtotal = 0;
let customerName = "";
let tax = 0;
let total = 0; // Define total as a global variable

// Event listener for adding/selecting a customer
document.querySelector('.add-customer button').addEventListener('click', () => {
  const choice = confirm("Click OK for 'Walk-in' or Cancel to enter the customer's name.");
  if (choice) {
    customerName = 'Walk-in';
  } else {
    const name = prompt('Enter Customer Name:');
    if (name && name.trim() !== "") {
      customerName = name.trim();
      let customers = JSON.parse(localStorage.getItem('customers')) || [];
      customers.push(customerName);
      localStorage.setItem('customers', JSON.stringify(customers));
    } else {
      customerName = 'Walk-in';
    }
  }
  updateCustomerDisplay();
  alert(`Customer set as ${customerName}.`);
});

function updateCustomerDisplay() {
  document.getElementById("customer-info").innerText = customerName;
  document.getElementById("customer-display").style.display = "block";
}

// Fetch product price dynamically and add to order
function addToOrder(name, price, quantity = 1) {
    // Add item to orderItems array with quantity
    orderItems.push({ name: name, price: price, quantity: quantity });
    
    // Update subtotal based on quantity
    subtotal += price * quantity;

    // Recalculate tax and total
    calculateTaxAndTotal();

    // Update displayed order items
    updateOrderDisplay();
}

function updateOrderDisplay() {
    const orderItemsDiv = document.getElementById('order-items');
    const subtotalDiv = document.getElementById('subtotal');
    const taxDiv = document.getElementById('tax');
    const totalDiv = document.getElementById('total');
  
    orderItemsDiv.innerHTML = ''; // Clear previous items
  
    orderItems.forEach(item => {
        const itemDiv = document.createElement('div');
        itemDiv.textContent = item.name + ' - ' + item.quantity + ' x ₱' + item.price.toFixed(2) + ' = ₱' + (item.price * item.quantity).toFixed(2);
        orderItemsDiv.appendChild(itemDiv);
    });
  
    subtotalDiv.textContent = '₱' + subtotal.toFixed(2);
    taxDiv.textContent = '₱' + tax.toFixed(2); // Display tax
    totalDiv.textContent = '₱' + total.toFixed(2); // Display total
}

function calculateTaxAndTotal() {
    tax = subtotal * 0.12; // 12% tax
    total = subtotal + tax;
}

console.log("Form Data:", {
    customer_name: customerName,
    subtotal: subtotal.toFixed(2),
    tax: tax.toFixed(2),
    total: total.toFixed(2),
    product_names: orderItems.map(item => item.name),
    quantities: orderItems.map(item => item.quantity),
    prices: orderItems.map(item => item.price)
});


function proceedOrder() {
    if (orderItems.length === 0) {
        alert("No items to proceed!");
        return;
    }
    if (customerName === "") {
        alert("Please add a customer before proceeding.");
        return;
    }

    // Send each item to the backend
    const formData = new FormData();
    formData.append("customer_name", customerName);
    formData.append("subtotal", subtotal.toFixed(2));
    formData.append("tax", tax.toFixed(2));
    formData.append("total", total.toFixed(2));
    
    // Add all items to the formData
    orderItems.forEach(item => {
        formData.append("product_name[]", item.name);
        formData.append("quantity[]", item.quantity);
        formData.append("price[]", item.price);
    });
    
    // Send the form data in a single request
    fetch("/MIDTERMPROJECT/submit_order.php", {
        method: "POST",
        body: formData,
    })
    .then(response => response.text())
    .then(data => {
        console.log("Server Response:", data);
    })
    .catch(error => console.error("Error submitting order:", error));
    

    // Store order data in localStorage (optional)
    const orderData = {
        customer: customerName,
        items: orderItems,
        subtotal: subtotal,
        tax: tax,
        total: total,
        timestamp: new Date().toISOString(),
        orderId: generateOrderId(),
        status: "process"
    };
    let orders = JSON.parse(localStorage.getItem("orders")) || [];
    orders.push(orderData);
    localStorage.setItem("orders", JSON.stringify(orders));

    alert(`Order placed for ${customerName}! Total: ₱${total.toFixed(2)}`);
    setTimeout(() => {
        window.location.href = "/MIDTERMPROJECT/orders/orders.php";
    }, 500);
}

function generateOrderId() {
    return Math.floor(Math.random() * 90000) + 10000;
}

function cancelOrder() {
    orderItems = [];
    customerName = "";
    document.getElementById("customer-info").innerText = "";
    document.getElementById("customer-display").style.display = "none";
    updateOrderSection();
    alert("Order has been cancelled.");
}
