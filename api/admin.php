<?php
require __DIR__ . '/../baglanti.php';
if (empty($_SESSION['yonetici'])) {
    header('Location: giris.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['sil'])) {
        $db->prepare('DELETE FROM menuler WHERE id = ?')->execute([(int) $_POST['sil']]);
    } else {
        $tarih = $_POST['tarih'] ?? '';
        $ad = trim($_POST['ad'] ?? '');
        if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $tarih) && $ad !== '') {
            // Yemek varsa aynı id kullanılır, yoksa eklenir
            $db->prepare('INSERT IGNORE INTO yemekler (ad) VALUES (?)')->execute([$ad]);
            $s = $db->prepare('SELECT id FROM yemekler WHERE ad = ?');
            $s->execute([$ad]);
            $db->prepare('INSERT IGNORE INTO menuler (tarih, yemek_id) VALUES (?, ?)')
               ->execute([$tarih, $s->fetchColumn()]);
        }
    }
    header('Location: admin.php');
    exit;
}
$liste = $db->query('SELECT m.id, m.tarih, y.ad FROM menuler m
    JOIN yemekler y ON y.id = m.yemek_id ORDER BY m.tarih, m.id')->fetchAll();
?>
<!DOCTYPE html>
<html lang="tr">
<head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="../stil.css"><title>Yönetim</title></head>
<body>
    <h1>Menü Yönetimi</h1>
    <a href="index.php">Menüye dön</a>
    <form method="post">
        <input type="date" name="tarih" required>
        <input name="ad" placeholder="Yemek adı" maxlength="100" required>
        <button>Ekle</button>
    </form>
    <form method="post">
        <ul>
        <?php foreach ($liste as $m): ?>
            <li><?= date('d.m.Y', strtotime($m['tarih'])) ?> · <?= e($m['ad']) ?>
                <button name="sil" value="<?= (int) $m['id'] ?>">Sil</button></li>
        <?php endforeach; ?>
        </ul>
    </form>
</body>
</html>
