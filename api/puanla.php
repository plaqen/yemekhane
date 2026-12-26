<?php
require __DIR__ . '/../baglanti.php';
if (empty($_SESSION['uye_id'])) {
    header('Location: giris.php');
    exit;
}
$yemek = filter_input(INPUT_POST, 'yemek_id', FILTER_VALIDATE_INT);
$puan = filter_input(INPUT_POST, 'puan', FILTER_VALIDATE_INT,
    ['options' => ['min_range' => 1, 'max_range' => 5]]);
$mesaj = 'Puan kaydedilemedi.';
if ($yemek && $puan) {
    try {
        $db->prepare('INSERT INTO puanlar (uye_id, yemek_id, puan) VALUES (?, ?, ?)')
           ->execute([$_SESSION['uye_id'], $yemek, $puan]);
        $mesaj = 'Puanınız kaydedildi.';
    } catch (PDOException $ex) {
        // 1062: UNIQUE(uye_id, yemek_id) ihlali
        if (($ex->errorInfo[1] ?? 0) == 1062) $mesaj = 'Bu yemeğe zaten puan verdiniz.';
    }
}
$_SESSION['mesaj'] = $mesaj;
header('Location: index.php');
