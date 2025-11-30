<?php
require 'protectedsession_check.php';
require 'config.php';

$id = $_SESSION['user_id'];

if(isset($_POST['update'])){
    $username = $_POST['username'];
    $email = $_POST['email'];

    $stmt = $mysqli->prepare("UPDATE users SET username=?, email=? WHERE id=?");
    $stmt->bind_param("ssi", $username, $email, $id);

    if($stmt->execute()){
        $_SESSION['username'] = $username;
        echo "Akun berhasil diperbarui!";
    } else {
        echo "Gagal: " . $stmt->error;
    }
}
?>

<link rel="stylesheet" href="style.css">

<form method="POST">
    <h2>Ganti Username / Email</h2>
    <input type="text" name="username" value="<?= $_SESSION['username']; ?>" required><br>
    <input type="email" name="email" placeholder="Email baru" required><br>
    <button name="update">Update</button>
</form>
