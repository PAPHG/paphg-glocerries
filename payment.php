<?php
session_start();

if (!isset($_SESSION['cart']) || count($_SESSION['cart']) === 0) {
    echo "<p>Your cart is empty! <a href='products.php'>Go shopping</a></p>";
    exit;
}

// Calculate total
$total = 0;
foreach ($_SESSION['cart'] as $item) {
    $total += $item['price'] * $item['qty'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment - PAPH G ONLINE SHOP</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h1 { color: #333; }
        label { display:block; margin-top:10px; }
        input, select { padding:8px; width:300px; }
        .btn { margin-top:20px; padding:10px 15px; border:none; cursor:pointer; background:#007bff; color:white; border-radius:5px; }
    </style>
</head>
<body>
    <h1>Checkout & Payment</h1>
    <p><strong>Total Amount:</strong> UGX <?= number_format($total) ?></p>

    <form action="place_order.php" method="POST">
        <label>Full Name:</label>
        <input type="text" name="customer_name" required>

        <label>Email:</label>
        <input type="email" name="customer_email" required>

        <label>Payment Method:</label>
        <select name="payment_method" required>
            <option value="Cash on Delivery">Cash on Delivery</option>
            <option value="Mobile Money">Mobile Money</option>
            <option value="PayPal">PayPal</option>
        </select>

        <input type="hidden" name="total" value="<?= $total ?>">
        <button type="submit" class="btn">Place Order</button>
    </form>
</body>
</html>
