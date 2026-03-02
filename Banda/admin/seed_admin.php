<?php
require __DIR__ . '/../includes/config.php';

$email = 'admin@banda.local';
$user  = 'admin';
$pass  = 'Admin123!'; 

$hash = password_hash($pass, PASSWORD_DEFAULT);

$pdo->prepare('INSERT INTO users (username,email,password,role) VALUES (?,?,?,?)')
    ->execute([$user,$email,$hash,'admin']);

echo "Admin criado: $email / $pass\n";
