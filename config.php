<?php
$mysqli = new mysqli("localhost", "root", "", "loginnn");

if($mysqli->connect_error){
    die("Connection Error: " . $mysqli->connect_error);
}
?>
