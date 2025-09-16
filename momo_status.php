<?php
$subscriptionKey = "cb44dada87fc4c098bbd0af46296c16d"; 
$referenceId = $_GET['ref']; // Pass the reference ID from momo_pay.php
$accessToken = "eyJ0eXAiOiJKV1QiLCJhbGciOiJSMjU2In0.eyJjbGllbnRJZCI6IjY0OTk4ZTFhLWEyNGItNDQ5Ni05YzNmLWUwZmM2Yjk3YTkwYyIsImV4cGlyZXMiOiIyMDI1LTA4LTI5VDA5OjI2OjA3LjMyNCIsInNlc3Npb25JZCI6IjdkZTYzMGNiLWVjNmYtNGI0OS1iYzU5LWNlYzQyZTEyYjI1ZCJ9.IeARx0pYW7bkNlEkoIiFyancI8B6GO8jREqTlls4woS7u7eZCi3anK_tbRf4mL2hOBbp2LMG13eFQ3kjKZoeusUPn5WYicukFbEmGOF68ZAUHhf2FuNTR-8bkbakoDZPjpKwhfqZJcDtS-XYMdNdtFv9byr1A-XXStKwOFAp3KxjiIR6T-pC3u5jRHjqHANmXZqESOvJ4I3fTy6Z2b1PkWo_CnuYLII6pC1oY3n4UXHDvgE_dwk_ukExIn4UG-8W3P0bfoRXRWGUyJIf_GDxNskQUSoftvSNtGGxFH_z9R1LWjlxoG51MYx-i_D-OrGMXH4vBPpc_HyW9-nkQokB5Q",
    "token_type": "access_token",
    "expires_in": 3600"; // Retrieve from token request

$ch = curl_init("https://sandbox.momodeveloper.mtn.com/collection/v1_0/requesttopay/$referenceId");

curl_setopt($ch, CURLOPT_HTTPHEADER, [
    "Authorization: Bearer $accessToken",
    "Ocp-Apim-Subscription-Key: $subscriptionKey"
]);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);

$response = curl_exec($ch);
curl_close($ch);

echo "<pre>";
echo "Payment Status:\n";
print_r($response);
echo "</pre>";
