<?php
// User login input
$inputPassword = "mypassword123";

// Fetch hashed password from database
$result = $conn->query("SELECT password FROM users WHERE email='epaphra@example.com'");
$row = $result->fetch_assoc();
$hashedPasswordFromDB = $row['password'];

// Verify
if (password_verify($inputPassword, $hashedPasswordFromDB)) {
    echo "Login successful!";
} else {
    echo "Wrong password!";
}
?>
