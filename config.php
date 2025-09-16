<?php
// MTN MoMo API Config
define("SUBSCRIPTION_KEY", "cb44dada87fc4c098bbd0af46296c16d");
define("USER_ID", "64998e1a-a24b-4496-9c3f-e0fc6b97a90c");
define("API_KEY", "6594dacbdeba4633aa3bb24d1a22f391");
define("ENVIRONMENT", "sandbox"); // change to 'production' when live

// DB Config
$host = "localhost";
$dbname = "paphg_db";
$username = "root";   // your MySQL username
$password = "";       // your MySQL password

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("DB Connection failed: " . $e->getMessage());
}
?>
