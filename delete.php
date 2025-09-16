<?php
// Database connection
$host = "localhost";
$user = "root"; // change if needed
$pass = "";     // change if needed
$dbname = "paphg_db";

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Database connection failed."]));
}

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $stmt = $conn->prepare("DELETE FROM orders WHERE id = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        echo json_encode(["status" => "success", "message" => "Order deleted successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to delete order"]);
    }
    $stmt->close();
} else {
    echo json_encode(["status" => "error", "message" => "No order ID provided"]);
}

$conn->close();
?>
