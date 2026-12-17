<?php

declare(strict_types=1);

namespace App\controllers;

use App\utils\ViewRenderer;
use App\models\vinyle;

class vinyleController{
    public function __construct(
        private vinyle $model,
        private ViewRenderer $renderer
    ) {}

    public function collection(): string
    {
        $vinyles = $this->model->findByUser((int) $_SESSION['user_id']);
        return $this->renderer->render('collection', ['vinyles' => $vinyles]);
    }

    public function showAdd(): string
    {
        $list = [];
        $error = null;

        try {
            $list = $this->model->findNotOwnedByUser((int) $_SESSION['user_id']);
        } catch (\Exception $e) {
            $error = $e->getMessage();
        }

        return $this->renderer->render('add', compact('list', 'error'));
    }

    public function add(): void
    {
        $userId = (int) $_SESSION['user_id'];
        $vinyleId = (int) ($_POST['vinyle_id'] ?? 0);

        if ($vinyleId > 0 && !$this->model->isInCollection($userId, $vinyleId)) {
            $this->model->addToCollection($userId, $vinyleId);
        }

        header('Location: index.php?page=collection');
        exit;
    }

    public function removeOne(): void
    {
        $userId = (int) $_SESSION['user_id'];
        $vinyleId = (int) ($_POST['vinyle_id'] ?? 0);
        
        if ($vinyleId > 0) {
            $this->model->removeOne($userId, $vinyleId);
        }

        header('Location: index.php?page=collection');
        exit;
    }
}