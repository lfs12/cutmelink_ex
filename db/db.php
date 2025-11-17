<?php
// db.php - Conexión PDO
// Corrijo conexión y aseguro función reutilizable
function getDbConnection() {
    $config = require __DIR__ . '/../config/config.php';
    try {
        $pdo = new PDO(
            "mysql:host=" . $config['db_host'] . ";dbname=" . $config['db_name'],
            $config['db_user'],
            $config['db_pass']
        );
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        return $pdo;
    } catch (PDOException $e) {
        die("Database connection failed: " . $e->getMessage());
    }
}
