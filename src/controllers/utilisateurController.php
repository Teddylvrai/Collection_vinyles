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

    public function showSignUp(?string $error = null, array $old = []): string
{
    return $this->renderer->render('signUp', [
        'error' => $error,
        'old'   => $old,
    ]);
}

    public function signUp(): string
    {
        $username = trim($_POST['username'] ?? '');
        $fullName = trim($_POST['full_name'] ?? '');
        $password = $_POST['password'] ?? '';
        $confirm = $_POST['password_confirm'] ?? '';

        $old = ['username' => $username, 'full_name' => $fullName];

        if ($username === '' || $password === ''){
            return $this->showSignUp('Remplis tout les champs obligtoires', $old);
        }
        if ($password !== $confirm){
            return $this->showSignUp('Les mot passe doivent correspondre', $old);
        }
        if ($this->model->findByUsername($username)){
            return $this->showSignUp("L'identifiant est déjà existant", $old);
        }

        $this->model->create($username, $password, $fullName);
        header('Location: index.php?page=login');
        exit;
    }

    public function logout(): void
    {
        session_destroy();
        header('Location: index.php?page=home');
        exit;
    }
}