<?php
require __DIR__ . '/../db.php';
require __DIR__ . '/../auth.php';

$ogrenci = giris_yapan();

// Puan kaydetme
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!$ogrenci) {
        header('Location: giris.php');
        exit;
    }
    $menuId = filter_input(INPUT_POST, 'menu_id', FILTER_VALIDATE_INT);
    $deger = filter_input(INPUT_POST, 'deger', FILTER_VALIDATE_INT,
        ['options' => ['min_range' => 1, 'max_range' => 5]]);
    $mesaj = 'hata';

    if ($menuId && $deger) {
        try {
            $ekle = $db->prepare('INSERT INTO puan (ogrenci_id, menu_id, deger) VALUES (?, ?, ?)');
            $ekle->execute([$ogrenci, $menuId, $deger]);
            $mesaj = 'tamam';
        } catch (PDOException $e) {
            // 1062: benzersizlik kısıtı, yani daha önce puan verilmiş
            if (($e->errorInfo[1] ?? 0) == 1062) {
                $mesaj = 'tekrar';
            }
        }
    }
    header("Location: index.php?mesaj=$mesaj");
    exit;
}

$mesajlar = [
    'tamam' => 'Puanın kaydedildi.',
    'tekrar' => 'Bu yemeğe zaten puan verdin.',
    'hata' => 'Puan kaydedilemedi.',
];
$mesaj = $mesajlar[$_GET['mesaj'] ?? ''] ?? '';

// Menü ve puan toplamları
$sql = 'SELECT m.id, m.tarih, y.ad, SUM(p.deger) AS toplam, COUNT(p.id) AS adet
        FROM menu m
        JOIN yemek y ON y.id = m.yemek_id
        LEFT JOIN puan p ON p.menu_id = m.id
        GROUP BY m.id, m.tarih, y.ad
        ORDER BY m.tarih, m.id';

$gunler = [];
foreach ($db->query($sql)->fetchAll() as $satir) {
    $gunler[$satir['tarih']][] = $satir;
}

// Giriş yapan öğrencinin verdiği puanlar: [menu_id => deger]
$benim = [];
if ($ogrenci) {
    $sorgu = $db->prepare('SELECT menu_id, deger FROM puan WHERE ogrenci_id = ?');
    $sorgu->execute([$ogrenci]);
    $benim = $sorgu->fetchAll(PDO::FETCH_KEY_PAIR);
}

function ortalama($toplam, $adet): string
{
    return $adet ? number_format($toplam / $adet, 1, ',', '') : '-';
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
    <?php if (!$ogrenci): ?>
        <p><a href="giris.php">Puan vermek için giriş yap</a></p>
    <?php endif; ?>
    <p><?= htmlspecialchars($mesaj) ?></p>

    <?php foreach ($gunler as $tarih => $yemekler): ?>
        <h2>
            <?= date('d.m.Y', strtotime($tarih)) ?>
            · ort. <?= ortalama(array_sum(array_column($yemekler, 'toplam')),
                               array_sum(array_column($yemekler, 'adet'))) ?>
        </h2>
        <ul>
            <?php foreach ($yemekler as $y): ?>
                <li>
                    <?= htmlspecialchars($y['ad']) ?>
                    (ort. <?= ortalama($y['toplam'], $y['adet']) ?>)

                    <?php if (isset($benim[$y['id']])): ?>
                        <strong>Puanın: <?= (int) $benim[$y['id']] ?></strong>
                    <?php elseif ($ogrenci): ?>
                        <form method="post" style="display:inline">
                            <input type="hidden" name="menu_id" value="<?= (int) $y['id'] ?>">
                            <?php for ($i = 1; $i <= 5; $i++): ?>
                                <button name="deger" value="<?= $i ?>"><?= $i ?></button>
                            <?php endfor; ?>
                        </form>
                    <?php endif; ?>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php endforeach; ?>
</body>
</html>
