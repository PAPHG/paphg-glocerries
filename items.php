<?php
session_start();

$products = [
  1 => ['name' => 'Sneakers', 'price' => 49.99, 'image' => 'images/sneakers.jpg'],
  2 => ['name' => 'Watch', 'price' => 199.99, 'image' => 'images/watch.jpg'],
  3 => ['name' => 'Backpack', 'price' => 79.99, 'image' => 'images/backpack.jpg'],
  4 => ['name' => 'Sunglasses', 'price' => 99.99, 'image' => 'images/sunglasses.jpg'],
];

// Remove item if requested
if (isset($_GET['remove'])) {
    $remove_id = (int)$_GET['remove'];
    if (isset($_SESSION['cart'][$remove_id])) {
        unset($_SESSION['cart'][$remove_id]);
    }
    header('Location: cart.php');
    exit;
}

$cart = $_SESSION['cart'] ?? [];
$total = 0;
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <title>Your Cart - Simple Online Shop</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>
<header>
  <h1>Simple Online Shop</h1>
  <a href="index.php" class="cart-link">Continue Shopping</a>
</header>

<div class="container">
  <h2>Your Cart</h2>
  <?php if (empty($cart)): ?>
    <p>Your cart is empty.</p>
  <?php else: ?>
    <table class="cart-table">
      <thead>
        <tr>
          <th>Product</th>
          <th>Qty</th>
          <th>Price</th>
          <th>Subtotal</th>
          <th>Action</th>
        </tr>
      </thead>
      <tbody>
      <?php foreach ($cart as $id => $qty):
        if (!isset($products[$id])) continue;
        $p = $products[$id];
        $subtotal = $qty * $p['price'];
        $total += $subtotal;
      ?>
        <tr>
          <td><?php echo htmlspecialchars($p['name']); ?></td>
          <td><?php echo $qty; ?></td>
          <td>$<?php echo number_format($p['price'], 2); ?></td>
          <td>$<?php echo number_format($subtotal, 2); ?></td>
          <td><a href="cart.php?remove=<?php echo $id; ?>" onclick="return confirm('Remove this item?')">Remove</a></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
    <h3>Total: $<?php echo number_format($total, 2); ?></h3>
  <?php endif; ?>
</div>
</body>
</html>
