<?php
session_start();
require 'config.php';

if(isset($_POST['login'])){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $stmt = $mysqli->prepare("SELECT id, password, username FROM users WHERE email=?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($id, $hash, $username);
    $stmt->fetch();

    if($stmt->num_rows > 0 && password_verify($password, $hash)){
        $_SESSION['user_id'] = $id;
        $_SESSION['username'] = $username;
        header("Location: home.php");
    } else {
        echo "Email atau password salah!";
    }
}
?>
<link rel="stylesheet" href="style.css">
<form method="POST">
    <h2>Login</h2>
    <input type="email" name="email" placeholder="Email" required><br>
    <input type="password" name="password" placeholder="Password" required><br>
    <button name="login">Login</button> <br><br>
    <a href="register.php">Register now</a>
</form>
