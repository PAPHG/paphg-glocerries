<?php
require_once "config.php";  // Load DB + API config
require_once "momo.php";    // Load MoMo functions

// Debugging: see what POST data is coming in
// echo '<pre>'; print_r($_POST); echo '</pre>';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone = trim($_POST['phone'] ?? '');
    $amount = trim($_POST['amount'] ?? '');
    $externalId = "ORDER_" . uniqid();

    if (empty($phone) || empty($amount)) {
        die("❌ Phone number and amount are required.");
    }

    echo "<h2>Processing MoMo Payment...</h2>";

    // 1️⃣ Get Access Token
    $token = getAccessToken();
    if (!$token) {
        die("❌ Failed to get access token. Please check your API keys.");
    }
    echo "✅ Access Token retrieved successfully.<br><br>";

    // 2️⃣ Request Payment
    $referenceId = requestPayment($amount, $phone, $externalId, $pdo);
    if (!$referenceId) {
        die("❌ Payment request failed.");
    }

    echo "✅ Payment request sent.<br>";
    echo "Transaction Reference: <strong>$referenceId</strong><br><br>";
    echo "📲 Please approve the MoMo payment request on your phone.<br><br>";

    // 3️⃣ Provide link to check status
    echo "<form method='post' action='check_status.php'>
            <input type='hidden' name='reference_id' value='$referenceId'>
            <button type='submit'>Check Payment Status</button>
          </form>";

} else {
    // Show form when page is first loaded
    ?>
    <h2>Place Order & Pay with MoMo</h2>
    <form method="post" action="place_order.php">
        Phone Number (e.g. 256777730957):<br>
        <input type="text" name="phone" required><br><br>

        Amount (UGX):<br>
        <input type="number" name="amount" required><br><br>

        <button type="submit">Pay with MoMo</button>
    </form>
    <?php
}
?>
