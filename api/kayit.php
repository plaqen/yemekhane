<?php
require __DIR__ . '/../baglanti.php';
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $no = trim($_POST['ogrenci_no'] ?? '');
    $sifre = $_POST['sifre'] ?? '';
    if ($no === '' || strlen($no) > 20 || strlen($sifre) < 6) {
        $hata = 'Öğrenci no girin; şifre en az 6 karakter olmalı.';
    } else {
        try {
            $db->prepare('INSERT INTO uyeler (ogrenci_no, sifre) VALUES (?, ?)')
               ->execute([$no, password_hash($sifre, PASSWORD_DEFAULT)]);
            header('Location: giris.php');
            exit;
        } catch (PDOException $ex) {
            if (($ex->errorInfo[1] ?? 0) != 1062) throw $ex;
            $hata = 'Bu öğrenci numarası zaten kayıtlı.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="../stil.css"><title>Kayıt</title></head>
<body>
    <h1>Kayıt Ol</h1>
    <p><?= e($hata) ?></p>
    <form method="post">
        <p>Öğrenci No <input name="ogrenci_no" required></p>
        <p>Şifre <input type="password" name="sifre" required></p>
        <button>Kayıt ol</button>
    </form>
    <p><a href="giris.php">Girişe dön</a></p>
</body>
</html>
