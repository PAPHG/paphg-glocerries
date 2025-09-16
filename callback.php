<?php
require "config.php";

$data = file_get_contents("php://input");
$transaction = json_decode($data, true);

if (!empty($transaction['referenceId']) && !empty($transaction['status'])) {
    $stmt = $pdo->prepare("UPDATE transactions SET status = ? WHERE reference_id = ?");
    $stmt->execute([$transaction['status'], $transaction['referenceId']]);
}

http_response_code(200);
echo "Callback received";
?>
