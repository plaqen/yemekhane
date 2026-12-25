
<?php
require __DIR__ . '/../db.php';
 
// Menüdeki her satırı yemek adıyla birlikte al
$sql = 'SELECT m.id, m.tarih, y.ad
        FROM menu m
        JOIN yemek y ON y.id = m.yemek_id
        ORDER BY m.tarih, m.id';
$satirlar = $db->query($sql)->fetchAll();
 
// Yemekleri tarihe göre grupla
$gunler = [];
foreach ($satirlar as $satir) {
    $gunler[$satir['tarih']][] = $satir['ad'];
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Haftalık Menü</title>
</head>
<body>
    <h1>Haftalık Menü</h1>
 
    <?php foreach ($gunler as $tarih => $yemekler): ?>
        <h2><?= date('d.m.Y', strtotime($tarih)) ?></h2>
        <ul>
            <?php foreach ($yemekler as $ad): ?>
                <li><?= htmlspecialchars($ad) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endforeach; ?>
</body>
</html>
 