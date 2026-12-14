<?php

declare(strict_types=1);

namespace App\controllers;

use App\models\utilisateur;
use App\utils\ViewRenderer;

class utilisateurController
{
    public function __construct(
        private utilisateur $model,
        private ViewRenderer $renderer
    ) {}

    public function index(): string
    {
        return $this->renderer->render('home');
    }

    public function showLogin(?string $error = null): string
    {
        return $this->renderer->render('login', ['error' => $error]);
    }

    public function login(): string
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        $user = $this->model->findByUsername($username);

        if ($user && $user['utilisateur_password'] === $password) {
            $_SESSION['user_id'] = $user['utilisateur_id'];
            header('Location: index.php?page=home');
            exit;
        }

        return $this->showLogin('Pseudo ou mot de passe incorrect.');
    }

    public function collection(): string
    {
        return $this->renderer->render('collection', [
            'username' => $_SESSION['username'] ?? '',
        ]);
    }

    public function showSignUp(?string $error = null): string
    {
        return $this->renderer->render('signUp', ['error' => $error]);
    }

    public function signUp(): string
    {
        //a faire
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: index.php?page=home');
        exit;
    }
}