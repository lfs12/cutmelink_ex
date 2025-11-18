<?php
// index.php - Punto de entrada y enrutador MVC
require_once __DIR__ . '/config/config.php';
require_once __DIR__ . '/controllers/HomeController.php';
require_once __DIR__ . '/models/UrlModel.php';
require_once __DIR__ . '/db/db.php';

// Obtener el path solicitado
$path = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
$scriptName = trim(dirname($_SERVER['SCRIPT_NAME']), '/');
if ($scriptName && strpos($path, $scriptName) === 0) {
    $path = substr($path, strlen($scriptName));
    $path = trim($path, '/');
}
$pathParts = explode('/', $path);

// Detectar si es un short_code (ej: /eff7c9)
if (isset($pathParts[0]) && strlen($pathParts[0]) === 6) {
    $short_code = $pathParts[0];
    $model = new UrlModel();
    $urlData = $model->getByShortCode($short_code);
    if ($urlData && $urlData['is_active']) {
        header('Location: ' . $urlData['original_url'], true, 302);
        exit;
    } else {
        http_response_code(404);
        echo 'URL not found or inactive.';
        exit;
    }
}

// Si no es short_code, mostrar la página principal
$controller = new HomeController();
$controller->index();
