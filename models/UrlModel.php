<?php
// Corrijo rutas de inclusión para la base de datos
require_once __DIR__ . '/../db/db.php';

class UrlModel {
    private $db;
    public function __construct() {
        $this->db = getDbConnection();
    }
    public function create($originalUrl) {
        $shortCode = bin2hex(random_bytes(3));
        $stmt = $this->db->prepare('INSERT INTO urls (short_code, original_url) VALUES (?, ?)');
        $stmt->execute([$shortCode, $originalUrl]);
        return $shortCode;
    }
    public function findByShortCode($shortCode) {
        $stmt = $this->db->prepare('SELECT original_url FROM urls WHERE short_code = ?');
        $stmt->execute([$shortCode]);
        return $stmt->fetchColumn();
    }
    public function getAllUrls() {
        // Selecciona solo columnas válidas según el esquema
        $stmt = $this->db->query('SELECT id, original_url, short_code, click_count, created_at, expires_at, is_active, custom_alias, user_ip FROM urls');
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
    // Ejemplo de método que podría haber usado 'hash', lo corrijo a 'short_code'
    public function getByShortCode($short_code) {
        $stmt = $this->db->prepare('SELECT id, original_url, short_code, click_count, created_at, expires_at, is_active, custom_alias, user_ip FROM urls WHERE short_code = :short_code');
        $stmt->execute(['short_code' => $short_code]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }
}
