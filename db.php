
<?php
// XAMPP varsayılanı: kullanıcı root, şifre boş
$db = new PDO(
    'mysql:host=localhost;dbname=yemekhane;charset=utf8mb4',
    'root',
    '',
    [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]
);