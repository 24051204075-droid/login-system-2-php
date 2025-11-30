<?php
require 'protectedsession_check.php';
?>
<link rel="stylesheet" href="style.css">
<h2>Welcome, <?= $_SESSION['username']; ?></h2>

<a href="change_password.php">Ganti Password</a><br>
<a href="change_account.php">Ganti Username / Email</a><br>
<a href="logout.php">Logout</a>
