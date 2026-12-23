<?php
require_once('db.php');
$pass = $_POST['pass'];
$email = $_POST['email']; 

$sql = "INSERT INTO `users` (pass,email) VALUES (?, ?)";

$stmt = $conn -> prepare($sql);
$stmt -> bind_param('ss', $pass, $email);
$stmt -> execute();