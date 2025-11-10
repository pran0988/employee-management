<?php

$password = 'Pranita123';

// create the hash using PHP's recommended function
$hash = password_hash($password, PASSWORD_DEFAULT);

echo "Password:" . $password . PHP_EOL;

echo "Hash" . $hash . PHP_EOL;


