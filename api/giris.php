<?php
require __DIR__ . '/../baglanti.php';
$hata = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $s = $db->prepare('SELECT * FROM uyeler WHERE ogrenci_no = ?');
    $s->execute([trim($_POST['ogrenci_no'] ?? '')]);
    $uye = $s->fetch();
    if ($uye && password_verify($_POST['sifre'] ?? '', $uye['sifre'])) {
        session_regenerate_id(true);
        $_SESSION['uye_id'] = (int) $uye['id'];
        $_SESSION['yonetici'] = (bool) $uye['yonetici'];
        header('Location: index.php');
        exit;
    }
    $hata = 'Öğrenci numarası veya şifre yanlış.';
}
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="../stil.css"><title>Giriş</title></head>
<body>
    <h1>Öğrenci Girişi</h1>
    <p><?= e($hata) ?></p>
    <form method="post">
        <p>Öğrenci No <input name="ogrenci_no" required></p>
        <p>Şifre <input type="password" name="sifre" required></p>
        <button>Giriş yap</button>
    </form>
    <p><a href="kayit.php">Kayıt ol</a></p>
</body>
</html>
