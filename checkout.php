<?php
session_start();

// Handle removing an item
if (isset($_GET['remove'])) {
    $remove = $_GET['remove'];
    foreach ($_SESSION['cart'] as $index => $item) {
        if ($item['name'] === $remove) {
            unset($_SESSION['cart'][$index]);
            $_SESSION['cart'] = array_values($_SESSION['cart']); // reindex
            break;
        }
    }
}

// Handle clearing cart
if (isset($_GET['clear'])) {
    unset($_SESSION['cart']);
    header("Location: checkout.php");
    exit;
}

// Handle updating quantity
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_qty'])) {
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['name'] === $_POST['name']) {
            $item['qty'] = max(1, intval($_POST['qty'])); // at least 1
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Checkout - PAPH G ONLINE SHOP</title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        h1 { color: #333; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #ddd; padding: 10px; text-align: center; }
        th { background: #f4f4f4; }
        img { width: 50px; height: 50px; }
        .btn { padding: 6px 12px; border: none; cursor: pointer; border-radius: 5px; text-decoration:none; }
        .btn-update { background: #28a745; color: white; }
        .btn-remove { background: #dc3545; color: white; }
        .btn-clear { background: #6c757d; color: white; margin-top: 20px; display:inline-block; }
        .btn-pay { background: #007bff; color: white; margin-top: 20px; display:inline-block; }
    </style>
</head>
<body>
   <h1>Checkout</h1>

<?php if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0): ?>
    <form action="place_order.php" method="POST">
        <table>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Price (UGX)</th>
                <th>Quantity</th>
                <th>Subtotal</th>
                <th>Action</th>
            </tr>
            <?php 
            $total = 0;
            foreach ($_SESSION['cart'] as $item): 
                $subtotal = $item['price'] * $item['qty'];
                $total += $subtotal;
            ?>
            <tr>
                <td><img src="<?= $item['image'] ?>" alt="<?= $item['name'] ?>"></td>
                <td><?= htmlspecialchars($item['name']) ?></td>
                <td><?= number_format($item['price']) ?></td>
                <td><?= $item['qty'] ?></td>
                <td><?= number_format($subtotal) ?></td>
                <td><!-- optional remove/update buttons --></td>
            </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="4"><strong>Total</strong></td>
                <td colspan="2"><strong>UGX <?= number_format($total) ?></strong></td>
            </tr>
        </table>

        <!-- Hidden total amount for PHP -->
        <input type="hidden" name="amount" value="<?= $total ?>">

        <!-- Phone input for MoMo -->
         <div class="login-container">
        <label for="phone">Phone Number (e.g. 256777730957):</label><br>
        <input type="text" name="phone" id="phone" required><br><br>

        <!-- Payment method -->
        <label>Payment Method:</label><br>
        <input type="radio" name="payment_method" value="cod" checked> Cash on Delivery<br>
        <input type="radio" name="payment_method" value="momo"> Mobile Money<br><br>

        <button type="submit">Place Order</button>
    <a href="checkout.php?clear=1" class="btn-clear">Clear Cart</a>
    </form>
</div>
<?php else: ?>
    <p>Your cart is empty.</p>
<?php endif; ?>

</body>
</html>
