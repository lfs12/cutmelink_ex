<?php
// index.php - Punto de entrada y enrutador MVC
require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../controllers/HomeController.php';
require_once __DIR__ . '/../models/UrlModel.php';
require_once __DIR__ . '/../db/db.php';

// Obtener el path solicitado
$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$basePath = trim(str_replace('public', '', dirname(__DIR__)), '/');
$pathParts = explode('/', $path);

// Detectar si es un short_code (ej: /cutmelink/public/eff7c9)
if (isset($pathParts[2]) && strlen($pathParts[2]) === 6) {
    $short_code = $pathParts[2];
    $model = new UrlModel();
    $urlData = $model->getByShortCode($short_code);
    if ($urlData && $urlData['is_active']) {
        header('Location: ' . $urlData['original_url'], true, 302);
        exit;
    } else {
        http_response_code(404);
        echo 'URL no encontrada o inactiva.';
        exit;
    }
}

// Si no es short_code, mostrar la página principal
$controller = new HomeController();
$controller->index();
