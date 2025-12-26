<?php
$password = "102030"; // plain password you want
$hash = password_hash($password, PASSWORD_DEFAULT);

echo $hash;
?>
