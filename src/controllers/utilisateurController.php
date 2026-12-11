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

        // Exercice : mot de passe en clair
        if ($user && $user['utilisateur_password'] === $password) {
            $_SESSION['user_id'] = $user['utilisateur_id'];
            header('Location: index.php?page=home');
            exit;
        }

        return $this->showLogin('Pseudo ou mot de passe incorrect.');
    }

    public function showSignUp(?string $error = null): string
    {
        return $this->renderer->render('signUp', ['error' => $error]);
    }

    public function signUp(): string
    {
        // vérifier les champs, créer l'utilisateur via le modèle, rediriger vers login
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: index.php?page=home');
        exit;
    }
}