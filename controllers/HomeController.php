<?php
// Corrijo rutas de inclusión y aseguro carga de modelo y vista
require_once __DIR__ . '/../models/UrlModel.php';

class HomeController {
    public function index() {
        $urlModel = new UrlModel();
        $urls = $urlModel->getAllUrls();
        require __DIR__ . '/../views/home.php';
    }
    public function redirect($hash) {
        global $pdo;
        $model = new UrlModel($pdo);
        $url = $model->findByHash($hash);
        if ($url) {
            header('Location: ' . $url, true, 301);
            exit;
        } else {
            http_response_code(404);
            echo 'URL no encontrada';
        }
    }
}
