<?php
$order_id = $_GET['order_id'] ?? null;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Order Complete</title>
</head>
<body>
    <h1>🎉 Thank You for Buying with epaphra stylish !</h1>
    <?php if ($order_id): ?>
        <p>Your order number is: <strong>#<?= htmlspecialchars($order_id) ?></strong></p>
    <?php endif; ?>
    <p>We will process your order soon.</p>
    <a href="product.php">
        <button>Continue Shopping</button></a>
</body>
</html>
