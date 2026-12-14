<?php

declare(strict_types=1);

session_start();

require_once __DIR__ . '/../vendor/autoload.php';

use App\controllers\utilisateurController;
use App\models\utilisateur;
use App\utils\ViewRenderer;

$renderer = new ViewRenderer();
$utilisateurModel = new utilisateur();
$controller = new utilisateurController($utilisateurModel, $renderer);

$page = $_GET['page'] ?? 'home';
$isPost = $_SERVER['REQUEST_METHOD'] === 'POST';

switch ($page) {
    case 'home':
        if (isset($_SESSION['user_id'])) {
        header('Location: index.php?page=collection');
        exit;
    }
        echo $controller->index();
        break;

    case 'login':
        echo $isPost ? $controller->login() : $controller->showLogin();
        break;

    case 'signup':
        echo $isPost ? $controller->signUp() : $controller->showSignUp();
        break;
        
    case 'collection':
    if (!isset($_SESSION['user_id'])) {
        header('Location: index.php?page=login');
        exit;
    }
    echo $controller->collection();
    break;

    case 'logout':
        $controller->logout();
        break;

    default:
        http_response_code(404);
        echo '<strong>404</strong> - Page introuvable';
        break;
}