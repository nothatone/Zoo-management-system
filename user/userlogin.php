<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
// Check if form is submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Hardcoded credentials for demo purposes (replace with database lookup)
    $validUsername = "user";
    $validPassword = "password123"; // Replace with a hashed password and `password_verify()` for production

    if ($username === $validUsername && $password === $validPassword) {
        $_SESSION['username'] = $username;
        echo "<script>alert('Login successful!'); window.location.href='dashboard.php';</script>";
    } else {
        $error = "Invalid username or password.";
    }
}
?>

<!-- HTML Form -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="style.css"> <!-- Link to your CSS file -->
</head>

<body>
    <div class="login-container">
        <h2>Login</h2>
        <?php if (!empty($error)) {
            echo "<p class='error'>$error</p>";
        } ?>
        <form method="POST" action="">
            <div class="form-group">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>
            </div>
            <button type="submit">Login</button>
        </form>
    </div>
</body>

</html>