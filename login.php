<?php
session_start();
require_once 'db/db.php';
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login — ShopVault</title>
    <link rel="stylesheet" href="./styles/auth.css">
</head>

<body class="auth-page">
    <div class="auth-card">
        <div class="logo">
            <h1>Shop<span>Vault</span></h1>
            <p>Welcome back! Sign in to continue</p>
        </div>

        <form method="post" class="auth-form" id="login" action="login.php">
            <div class="input-group">
                <label for="log-user">Username</label>
                <input type="text" id="log-user" name="txtuser" placeholder="Enter your username" required>
            </div>
            <div class="input-group">
                <label for="log-pass">Password</label>
                <input type="password" id="log-pass" name="password" placeholder="Enter your password" required>
            </div>
            <button type="submit" class="auth-btn">Sign In</button>
        </form>

        <div class="auth-footer">
            <p>Don't have an account? <a href="register.php">Create one</a></p>
        </div>
    </div>
</body>

</html>

<?php
if (isset($_POST['txtuser'])) {
    $db = new Database();

    $username = $_POST['txtuser'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM db_master WHERE username = '$username'";
    $result = mysqli_query($db->conn, $sql);

    if (mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);

        if (password_verify($password, $row['password'])) {
            $_SESSION['username'] = $username;
            $_SESSION['name'] = $row['name'];
            echo "<script>window.location.href='landing.php';</script>";
        } else {
            echo "<script>alert('Wrong password!');</script>";
        }
    } else {
        echo "<script>alert('Username not found! Please register first.');</script>";
    }
}
?>