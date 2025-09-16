<?php
// Database connection
$host = "localhost";
$user = "root"; // change if needed
$pass = "";     // change if needed
$dbname = "paphg_db";

$conn = new mysqli($host, $user, $pass, $dbname);
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

// Check if form submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $quantity = intval($_POST['quantity']);
    $customer_name = $_POST['customer_name'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $payment_method = $_POST['payment_method'];

    // Update order in DB
    $stmt = $conn->prepare("UPDATE orders SET quantity=?, customer_name=?, phone=?, address=?, payment_method=? WHERE id=?");
    $stmt->bind_param("issssi", $quantity, $customer_name, $phone, $address, $payment_method, $id);

    if ($stmt->execute()) {
        header("Location: view_orders.php?updated=1");
        exit();
    } else {
        echo "Error updating order: " . $stmt->error;
    }
}

// Fetch order details
if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("SELECT * FROM orders WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $order = $result->fetch_assoc();
    if (!$order) {
        die("Order not found");
    }
} else {
    die("Order ID not provided");
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Edit Order</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f4f4;
        }
        .container {
            width: 500px;
            margin: 50px auto;
            background: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px #ccc;
        }
        input, select, button {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
        }
        button {
            background: green;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background: darkgreen;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Order #<?php echo $order['id']; ?></h2>
        <form method="POST">
            <input type="hidden" name="id" value="<?php echo $order['id']; ?>">

            <label>Quantity:</label>
            <input type="number" name="quantity" value="<?php echo $order['quantity']; ?>" required>

            <label>Customer Name:</label>
            <input type="text" name="customer_name" value="<?php echo $order['customer_name']; ?>" required>

            <label>Phone:</label>
            <input type="text" name="phone" value="<?php echo $order['phone']; ?>" required>

            <label>Address:</label>
            <input type="text" name="address" value="<?php echo $order['address']; ?>" required>

            <label>Payment Method:</label>
            <select name="payment_method" required>
                <option value="Cash" <?php if ($order['payment_method'] == "Cash") echo "selected"; ?>>Cash</option>
                <option value="Credit Card" <?php if ($order['payment_method'] == "Credit Card") echo "selected"; ?>>Credit Card</option>
                <option value="Mobile Money" <?php if ($order['payment_method'] == "Mobile Money") echo "selected"; ?>>Mobile Money</option>
            </select>

            <button type="submit">Update Order</button>
        </form>
    </div>
</body>
</html>
