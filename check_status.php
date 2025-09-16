<?php
require "momo.php";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $referenceId = $_POST['reference_id'] ?? null;

    if (!$referenceId) {
        die("❌ No reference ID provided.");
    }

    // 1️⃣ Get current transaction status from MTN MoMo API
    $status = checkTransactionStatus($referenceId);

    echo "<h3>Transaction Status Debug</h3>";
    echo "<pre>";
    print_r($status);
    echo "</pre>";

    if (isset($status['status'])) {
        $transactionStatus = $status['status'];

        echo "<br>✅ Transaction Status: <strong>$transactionStatus</strong><br>";

        // 2️⃣ Update status in DB
        try {
            $stmt = $pdo->prepare("UPDATE transactions SET status = ? WHERE reference_id = ?");
            $stmt->execute([$transactionStatus, $referenceId]);
            echo "✅ Database updated successfully with latest status.<br>";
        } catch (PDOException $e) {
            echo "❌ Failed to update DB: " . $e->getMessage();
        }

    } else {
        echo "❌ Could not retrieve status. Response might be invalid.";
    }
}
?>
