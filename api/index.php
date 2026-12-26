<?php
require __DIR__ . '/../baglanti.php';
$mesaj = $_SESSION['mesaj'] ?? '';
unset($_SESSION['mesaj']);
$satirlar = $db->query(
    'SELECT m.tarih, y.id, y.ad, AVG(p.puan) AS ortalama
     FROM menuler m
     JOIN yemekler y ON y.id = m.yemek_id
     LEFT JOIN puanlar p ON p.yemek_id = y.id
     GROUP BY m.id, m.tarih, y.id, y.ad
     ORDER BY m.tarih, m.id')->fetchAll();
$gunler = [];
foreach ($satirlar as $s) $gunler[$s['tarih']][] = $s;
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><title>Haftalık Menü</title></head>
<body>
    <h1>Haftalık Menü</h1>
    <?php if (empty($_SESSION['uye_id'])): ?>
        <a href="giris.php">Giriş</a> · <a href="kayit.php">Kayıt</a>
    <?php else: ?>
        <a href="cikis.php">Çıkış</a>
        <?php if ($_SESSION['yonetici']): ?> · <a href="admin.php">Yönetim</a><?php endif; ?>
    <?php endif; ?>
    <p><?= e($mesaj) ?></p>
    <?php foreach ($gunler as $tarih => $yemekler): ?>
        <h2><?= date('d.m.Y', strtotime($tarih)) ?></h2>
        <ul>
        <?php foreach ($yemekler as $y): ?>
            <li>
                <?= e($y['ad']) ?> (ort. <?= $y['ortalama'] === null ? '-' : number_format((float) $y['ortalama'], 1, ',', '') ?>)
                <?php if (!empty($_SESSION['uye_id'])): ?>
                <form method="post" action="puanla.php" style="display:inline">
                    <input type="hidden" name="yemek_id" value="<?= (int) $y['id'] ?>">
                    <?php for ($i = 1; $i <= 5; $i++): ?>
                        <button name="puan" value="<?= $i ?>"><?= $i ?></button>
                    <?php endfor; ?>
                </form>
                <?php endif; ?>
            </li>
        <?php endforeach; ?>
        </ul>
    <?php endforeach; ?>
</body>
</html>
