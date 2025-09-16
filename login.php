<?php
session_start();
require 'db.php';
$email = "";
$passwordInput = "";

if (isset($_POST['login'])) {
    $email =trim ($_POST['email']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        $stmt->bind_result($id, $username, $hashedPassword);
        $stmt->fetch();

        if (password_verify($password, $hashedPassword)) {
            $_SESSION['user_id'] = $id;
            $_SESSION['username'] = $username;
            header("Location: dashboard.html");
            exit();
        } else {
            $error = "Incorrect password!";
        }
    } else {
        $error = "No account found with that email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login</title>
     <link rel="stylesheet" href="stylee.css">
</head>
<body>
<?php if(isset($error)) echo "<p style='color:red;'>$error</p>"; ?>
<?php if(isset($_SESSION['success'])) { echo "<p style='color:green'>".$_SESSION['success']."</p>"; unset($_SESSION['success']); } ?>
<div class="login-container">
<form method="POST" action="" class="login-form">
    <h2>Login</h2>
    <input type="email" name="email" placeholder="Email" required><br><br>
    <input type="password" name="password" placeholder="Password" required><br><br>
    <button type="submit" name="login">Login</button>
    <p class="forgot"><a href="#">Forgot Password?</a></p>
<p>Don't have an account? <a href="register.php">Register</a></p>
</form>
</div>
</body>
</html>
