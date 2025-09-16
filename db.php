<?php
$servername = "localhost";
$db_username = "root";   // WAMP default
$db_password = "";       // WAMP default
$dbname = "paphg_db";

// Create connection
$conn = new mysqli($servername, $db_username, $db_password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>
