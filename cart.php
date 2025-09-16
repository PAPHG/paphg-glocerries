<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $product = [
        "name" => $_POST['name'],
        "price" => (float)$_POST['price'],
        "image" => $_POST['image'],
        "qty" => 1
    ];

    // If cart not created, create it
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // Check if product already in cart
    $found = false;
    foreach ($_SESSION['cart'] as &$item) {
        if ($item['name'] === $product['name']) {
            $item['qty']++;
            $found = true;
            break;
        }
    }
    if (!$found) {
        $_SESSION['cart'][] = $product;
    }
}

// Display cart
echo "<h1>Your Cart</h1>";

if (isset($_SESSION['cart']) && count($_SESSION['cart']) > 0) {
    echo "<form method='POST' action='cart.php'>";
    echo "<input type='hidden' name='action' value='update'>";
    echo "<table border='1' cellpadding='10'>";
    echo "<tr><th>Image</th><th>Product</th><th>Price</th><th>Quantity</th><th>Subtotal</th><th>Action</th></tr>";

    $total = 0;
    foreach ($_SESSION['cart'] as $index => $item) {
        $subtotal = $item['price'] * $item['qty'];
        $total += $subtotal;

        echo "<tr>
            <td><img src='{$item['image']}' width='50'></td>
            <td>{$item['name']}</td>
            <td>UGX " . number_format($item['price']) . "</td>
            <td><input type='number' name='qty[$index]' value='{$item['qty']}' min='0'></td>
            <td>UGX " . number_format($subtotal) . "</td>
            <td>
                <form action='cart.php' method='POST' style='display:inline;'>
                    <input type='hidden' name='action' value='delete'>
                    <input type='hidden' name='index' value='{$index}'>
                    <button type='submit'>🗑️ Delete</button>
                </form>
            </td>
        </tr>";
    }

    echo "<tr><td colspan='4' align='right'><strong>Total:</strong></td><td colspan='2'><strong>UGX " . number_format($total) . "</strong></td></tr>";
    echo "</table><br>";

    echo "<button type='submit'>Update Quantities</button>";
    echo "</form><br>";

    echo "<form action='checkout.php' method='POST'>
            <button type='submit'>✅ Confirm Order</button>
          </form>";
} else {
    echo "<p>Cart is empty!</p>";
}
?>
