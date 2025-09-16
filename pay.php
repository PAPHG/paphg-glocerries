<?php
require "momo.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $phone = $_POST['phone'];
    $amount = $_POST['amount'];
    $externalId = "ORDER_" . rand(1000, 9999);

    $referenceId = requestPayment($amount, $phone, $externalId, $pdo);

    echo "Payment request sent. Reference ID: " . $referenceId;
}
?>

<form method="post">
    Phone Number: <input type="text" name="phone" required><br>
    Amount: <input type="number" name="amount" required><br>
    <button type="submit">Pay with MoMo</button>
</form>
