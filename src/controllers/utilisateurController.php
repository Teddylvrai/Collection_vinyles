<?php

declare(strict_types=1);

namespace App\controllers;

use App\models\utilisateur;
use App\utils\ViewRenderer;

class utilisateurController
{
    private utilisateur $utilisateurModel;
    private ViewRenderer $renderer;

    public function __construct(
        utilisateur $utilisateurModel,
        ViewRenderer $renderer
    ) {
        $this->utilisateurModel = $utilisateurModel;
        $this->renderer = $renderer;
    }

    public function index(): string
    {
        $utilisateurs = $this->utilisateurModel->findAll();

        return $this->renderer->render('home', [
            'utilisateurs' => $utilisateurs,
            'errors' => [],
            'old' => [
                'utilisateur_username' => '',
                'full_name' => '',
            ],
        ]);
    }

    public function create(): string
    {
        $errors = [];
        $old = [
            'utilisateur_username' => '',
            'full_name' => '',
        ];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $username = trim((string) ($_POST['utilisateur_username'] ?? ''));
            $fullName = trim((string) ($_POST['full_name'] ?? ''));

            $old['utilisateur_username'] = $username;
            $old['full_name'] = $fullName;

            if ($username === '') {
                $errors[] = "Le nom d'utilisateur est obligatoire.";
            }
            if ($fullName === '') {
                $errors[] = 'Le nom complet est obligatoire.';
            }

            if (empty($errors)) {
                $created = $this->utilisateurModel->create([
                    'utilisateur_username' => $username,
                    'full_name' => $fullName,
                ]);

                if ($created) {
                    header('Location: index.php');
                    exit;
                }

                $errors[] = "Impossible d'enregistrer l'utilisateur.";
            }
        }

        $utilisateurs = $this->utilisateurModel->findAll();

        return $this->renderer->render('home', [
            'utilisateurs' => $utilisateurs,
            'errors' => $errors,
            'old' => $old,
        ]);
    }

    public function delete(int $id): void
    {
        if ($id > 0) {
            $this->utilisateurModel->delete($id);
        }

        header('Location: index.php');
        exit;
    }
}