<?php
require __DIR__ . '/../baglanti.php';
 
// Giriş yapmayan kayıt sayfasına gider
if (empty($_SESSION['uye_id'])) {
    header('Location: kayit.php');
    exit;
}
 
$mesaj = $_SESSION['mesaj'] ?? '';
unset($_SESSION['mesaj']);
 
// Menü, ortalama puan ve benim puanım (tarihe göre gruplu)
$sorgu = $db->prepare(
    'SELECT m.tarih, y.id, y.ad,
        (SELECT AVG(puan) FROM puanlar WHERE yemek_id = y.id) AS ortalama,
        (SELECT puan FROM puanlar WHERE yemek_id = y.id AND uye_id = ?) AS benim
     FROM menuler m
     JOIN yemekler y ON y.id = m.yemek_id
     ORDER BY m.tarih, m.id');
$sorgu->execute([$_SESSION['uye_id']]);
$gunler = $sorgu->fetchAll(PDO::FETCH_GROUP);
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="../stil.css">
    <title>Haftalık Menü</title>
</head>
<body>
    <h1>🍽️Haftalık Menü</h1>
    <a href="cikis.php">Çıkış</a>
    <?php if ($_SESSION['yonetici']): ?> <a href="admin.php">Yönetim</a><?php endif; ?>
    <p><?= e($mesaj) ?></p>
 
    <?php foreach ($gunler as $tarih => $yemekler): ?>
        <h2><?= date('d.m.Y', strtotime($tarih)) ?></h2>
        <ul>
        <?php foreach ($yemekler as $y): ?>
            <li>
                <?= e($y['ad']) ?> (ort. <?= $y['ortalama'] ? round($y['ortalama'], 1) : '-' ?>)
                <form method="post" action="puanla.php">
                    <input type="hidden" name="yemek_id" value="<?= $y['id'] ?>">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <button name="puan" value="<?= $i ?>" class="<?= $i == $y['benim'] ? 'secili' : '' ?>"><?= $i ?></button>
                    <?php endfor; ?>
                </form>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endforeach; ?>
</body>
</html>
