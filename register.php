<?php
session_start();
require_once 'db/db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Register — ShopVault</title>
    <link rel="stylesheet" href="./styles/auth.css">
</head>

<body class="auth-page">
    <div class="auth-card">
        <div class="logo">
            <h1>Shop<span>Vault</span></h1>
            <p>Create your account to get started</p>
        </div>

        <form method="post" class="auth-form" id="register" action="register.php">
            <div class="input-group">
                <label for="reg-user">Username</label>
                <input type="text" id="reg-user" name="txtuser" placeholder="Choose a username" required>
            </div>
            <div class="input-group">
                <label for="reg-name">Full Name</label>
                <input type="text" id="reg-name" name="txtname" placeholder="Enter your full name" required>
            </div>
            <div class="input-group">
                <label for="reg-email">Email</label>
                <input type="email" id="reg-email" name="txtemail" placeholder="you@example.com" required>
            </div>
            <div class="input-group">
                <label for="reg-mobile">Mobile</label>
                <input type="tel" id="reg-mobile" name="txtmobile" placeholder="10-digit mobile number" required>
            </div>
            <div class="input-group">
                <label for="reg-pass">Password</label>
                <input type="password" id="reg-pass" name="password" placeholder="Create a strong password" required>
            </div>
            <button type="submit" class="auth-btn">Create Account</button>
        </form>

        <div class="auth-footer">
            <p>Already have an account? <a href="login.php">Sign in</a></p>
        </div>
    </div>
</body>

</html>

<?php
if (isset($_POST['txtuser'])) {
    $db = new Database();

    $username = $_POST['txtuser'];
    $name = $_POST['txtname'];
    $email = $_POST['txtemail'];
    $mobile = $_POST['txtmobile'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    $sql = "INSERT INTO db_master (username, name, email, mobile, password) 
            VALUES ('$username', '$name', '$email', '$mobile', '$password')";

    $result = mysqli_query($db->conn, $sql);

    if ($result) {
        echo "<script>alert('Registration successful!'); window.location.href='login.php';</script>";
    } else {
        echo "<script>alert('Registration failed!');</script>";
    }
}
?>