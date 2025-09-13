<?php
$password = 'admin123'; // Choose your desired admin password
$hashed_password = password_hash($password, PASSWORD_BCRYPT);
echo $hashed_password;
?>