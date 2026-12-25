<?php
// Oturum, imzalı çerezde tutulur (Vercel'de de çalışır).

function gizli_anahtar(): string
{
    $anahtar = getenv('GIZLI_ANAHTAR');
    if ($anahtar) {
        return $anahtar;
    }
    if (getenv('VERCEL')) {
        exit('GIZLI_ANAHTAR tanımlı değil.');
    }
    return 'yalnizca-yerel-deneme';
}

function oturum_ac(int $ogrenciId): void
{
    $imza = hash_hmac('sha256', (string) $ogrenciId, gizli_anahtar());
    setcookie('oturum', "$ogrenciId.$imza", [
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => (bool) getenv('VERCEL'),
    ]);
}

// Giriş yapılmışsa öğrenci id'sini, yapılmamışsa null döndürür
function giris_yapan(): ?int
{
    $parca = explode('.', $_COOKIE['oturum'] ?? '');
    if (count($parca) !== 2) {
        return null;
    }
    $beklenen = hash_hmac('sha256', $parca[0], gizli_anahtar());
    return hash_equals($beklenen, $parca[1]) ? (int) $parca[0] : null;
}
