<?php
require 'protectedsession_check.php';
require 'config.php';

if(isset($_POST['change'])){
    $old = $_POST['old'];
    $new = $_POST['new'];

    $id = $_SESSION['user_id'];


    $stmt = $mysqli->prepare("SELECT password FROM users WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->store_result();
    $stmt->bind_result($hash);
    $stmt->fetch();

    if(password_verify($old, $hash)){
        $newHash = password_hash($new, PASSWORD_DEFAULT);
        $upd = $mysqli->prepare("UPDATE users SET password=? WHERE id=?");
        $upd->bind_param("si", $newHash, $id);
        $upd->execute();
        echo "Password berhasil diubah!";
    } else {
        echo "Password lama salah!";
    }
}
?>

<link rel="stylesheet" href="style.css">

<form method="POST">
    <h2>Ganti Password</h2>
    <input type="password" name="old" placeholder="Password lama" required><br>
    <input type="password" name="new" placeholder="Password baru" required><br>
    <button name="change">Ubah</button>
</form>
