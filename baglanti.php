<?php
// Yerelde XAMPP ayarları, canlıda ortam değişkenleri kullanılır.
$secenek = [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
];
if (getenv('VERCEL')) {
    $ssl = defined('Pdo\Mysql::ATTR_SSL_CA') ? constant('Pdo\Mysql::ATTR_SSL_CA') : PDO::MYSQL_ATTR_SSL_CA;
    $secenek[$ssl] = getenv('DB_SSL_CA') ?: '/etc/pki/tls/certs/ca-bundle.crt';
}
$db = new PDO(
    'mysql:host=' . (getenv('DB_HOST') ?: 'localhost') .
    ';port=' . (getenv('DB_PORT') ?: '3306') .
    ';dbname=' . (getenv('DB_NAME') ?: 'sahin') . ';charset=utf8mb4',
    getenv('DB_USER') ?: 'root',
    getenv('DB_PASS') ?: '',
    $secenek
);

// SESSION verisini veritabanında tutar
class VtOturum implements SessionHandlerInterface
{
    public function __construct(private PDO $db) {}
    public function open(string $path, string $name): bool { return true; }
    public function close(): bool { return true; }
    public function read(string $id): string|false
    {
        $s = $this->db->prepare('SELECT veri FROM oturumlar WHERE id = ?');
        $s->execute([$id]);
        return (string) $s->fetchColumn();
    }
    public function write(string $id, string $data): bool
    {
        return $this->db->prepare('REPLACE INTO oturumlar VALUES (?, ?, ?)')->execute([$id, $data, time()]);
    }
    public function destroy(string $id): bool
    {
        return $this->db->prepare('DELETE FROM oturumlar WHERE id = ?')->execute([$id]);
    }
    public function gc(int $omur): int|false
    {
        $s = $this->db->prepare('DELETE FROM oturumlar WHERE zaman < ?');
        $s->execute([time() - $omur]);
        return $s->rowCount();
    }
}
session_set_save_handler(new VtOturum($db), true);
session_start([
    'cookie_httponly' => true,
    'cookie_samesite' => 'Lax',
    'cookie_secure' => (bool) getenv('VERCEL'),
    'use_strict_mode' => true,
]);

function e($metin): string { return htmlspecialchars((string) $metin); }
