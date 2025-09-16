<?php
require_once "config.php";

/**
 * Get MTN MoMo Access Token
 */
function getAccessToken() {
    $url = "https://sandbox.momodeveloper.mtn.com/collection/token/";

    $headers = [
        "Ocp-Apim-Subscription-Key: " . SUBSCRIPTION_KEY,
        "Authorization: Basic " . base64_encode(USER_ID . ":" . API_KEY),
        "Content-Type: application/json"
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    $result = json_decode($response, true);
    return $result['access_token'] ?? null;
}

/**
 * Request a MoMo Payment
 */
function requestPayment($amount, $phone, $externalId, $pdo) {
    $token = getAccessToken();
    if (!$token) {
        return false;
    }

    $referenceId = uniqid("momo_");

    $url = "https://sandbox.momodeveloper.mtn.com/collection/v1_0/requesttopay";
    $headers = [
        "Authorization: Bearer $token",
        "X-Reference-Id: $referenceId",
        "X-Target-Environment: " . ENVIRONMENT,
        "Ocp-Apim-Subscription-Key: " . SUBSCRIPTION_KEY,
        "Content-Type: application/json"
    ];

    $data = [
        "amount" => $amount,
        "currency" => "UGX",
        "externalId" => $externalId,
        "payer" => [
            "partyIdType" => "MSISDN",
            "partyId" => $phone
        ],
        "payerMessage" => "Payment for Order $externalId",
        "payeeNote" => "Thanks for your payment"
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    // Save transaction in DB as pending
    try {
        $stmt = $pdo->prepare("INSERT INTO transactions 
            (reference_id, external_id, phone, amount, status, created_at) 
            VALUES (?, ?, ?, ?, 'pending', NOW())");
        $stmt->execute([$referenceId, $externalId, $phone, $amount]);
    } catch (PDOException $e) {
        error_log("DB Error: " . $e->getMessage());
    }

    return $referenceId;
}

/**
 * Check the status of a MoMo transaction
 */
function checkTransactionStatus($referenceId) {
    $token = getAccessToken();
    $url = "https://sandbox.momodeveloper.mtn.com/collection/v1_0/requesttopay/$referenceId";

    $headers = [
        "Authorization: Bearer $token",
        "X-Target-Environment: " . ENVIRONMENT,
        "Ocp-Apim-Subscription-Key: " . SUBSCRIPTION_KEY
    ];

    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    $response = curl_exec($ch);
    curl_close($ch);

    return json_decode($response, true);
}
?>
