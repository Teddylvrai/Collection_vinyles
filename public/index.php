<?php

declare(strict_types=1);

require_once __DIR__ . '/../vendor/autoload.php';

use App\controllers\utilisateurController;
use App\models\utilisateur;
use App\utils\ViewRenderer;

$renderer = new ViewRenderer();
$utilisateurModel = new utilisateur();
$controller = new utilisateurController($utilisateurModel, $renderer);

$route = $_GET['route'] ?? 'home';
$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

switch ($route) {
    case 'home':
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            echo $controller->create();
        } else {
            echo $controller->index();
        }
        break;

    case 'create':
        echo $controller->create();
        break;

    case 'delete':
        $deleteId = (int) ($_POST['id'] ?? $id);
        $controller->delete($deleteId);
        break;

    default:
        http_response_code(404);
        echo '<strong>404</strong> - Page introuvable';
        break;
}