<?php
require __DIR__ . '/../db.php';
require __DIR__ . '/../auth.php';

$hata = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sorgu = $db->prepare('SELECT id, sifre_hash FROM ogrenci WHERE ogrenci_no = ?');
    $sorgu->execute([$_POST['ogrenci_no'] ?? '']);
    $ogrenci = $sorgu->fetch();

    if ($ogrenci && password_verify($_POST['sifre'] ?? '', $ogrenci['sifre_hash'])) {
        oturum_ac((int) $ogrenci['id']);
        header('Location: index.php');
        exit;
    }
    $hata = 'Öğrenci numarası veya şifre yanlış.';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giriş</title>
</head>
<body>
    <h1>Öğrenci Girişi</h1>
    <p><?= htmlspecialchars($hata) ?></p>
    <form method="post">
        <p><label>Öğrenci No <input name="ogrenci_no" required></label></p>
        <p><label>Şifre <input type="password" name="sifre" required></label></p>
        <button>Giriş yap</button>
    </form>
</body>
</html>
