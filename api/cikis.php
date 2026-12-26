<?php
require __DIR__ . '/../baglanti.php';
$_SESSION = [];
session_destroy();
header('Location: index.php');
