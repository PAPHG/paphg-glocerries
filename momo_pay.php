<?php
// MTN MoMo Sandbox Credentials
$subscriptionKey = "YOUR_SUBSCRIPTION_KEY"; 
$apiUser = "YOUR_API_USER";
$apiKey = "YOUR_API_KEY";
$phone = "256700000000"; // Test phone number (international format)
$amount = 20000; // Amount in UGX
$currency = "UGX";

// STEP 1: Get Access Token
$ch = curl_init("https://sandbox.momodeveloper.mtn.com/collection/token/");

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Basic " . base64_encode("$apiUser:$apiKey"),
    "Ocp-Apim-Subscription-Key: $subscriptionKey",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$tokenResponse = curl_exec($ch);
curl_close($ch);

$tokenData = json_decode($tokenResponse, true);
$accessToken = $tokenData['access_token'];

// STEP 2: Send Payment Request
$referenceId = uniqid(); // Unique transaction ID

$data = [
    "amount" => $amount,
    "currency" => $currency,
    "externalId" => "ORDER_" . time(),
    "payer" => [
        "partyIdType" => "MSISDN",
        "partyId" => $phone
    ],
    "payerMessage" => "Payment for Order",
    "payeeNote" => "PAPH G Online Shop"
];

$ch = curl_init("https://sandbox.momodeveloper.mtn.com/collection/v1_0/requesttopay");

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $accessToken",
    "X-Reference-Id: $referenceId",
    "Ocp-Apim-Subscription-Key: $subscriptionKey",
    "Content-Type: application/json"
]);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

echo "<pre>";
echo "Payment Request Sent:\n";
print_r($response);
echo "\nTransaction Reference: $referenceId\n";
echo "</pre>";
