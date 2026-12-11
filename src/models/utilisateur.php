<?php

declare(strict_types=1);

namespace App\models;

use PDO;
use PDOException;
use Exception;

class utilisateur extends baseModel {
    public function create(array $data) : bool{
        try {
            $stmt = $this->db->prepare("INSERT INTO utilisateur (utilisateur_username, full_name) VALUES (:utilisateur_username, :full_name)");
            return $stmt->execute([
                ':utilisateur_username' => $data['utilisateur_username'],
                ':full_name' => $data['full_name'],
            ]);
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function findAll(){
        try{
            $stmt = $this->db->query('SELECT * FROM utilisateur');
            return $stmt->fetchAll();
        } catch (PDOException $e){
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function update(int $id, array $data): bool {
        try{
            $stmt = $this->db->prepare('UPDATE utilisateur SET utilisateur_username = :utilisateur_username, full_name = :full_name WHERE utilisateur_id = :utilisateur_id');
            return $stmt->execute([
                ':utilisateur_username' => $data['utilisateur_username'],
                ':full_name' => $data['full_name'],
                ':utilisateur_id' => $id
            ]);
        }catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function delete(int $id) : bool {
        try{
            $stmt = $this->db->prepare('DELETE FROM utilisateur WHERE utilisateur_id = :utilisateur_id');
            $stmt->execute([
                ':utilisateur_id' => $id
            ]);
            return $stmt->rowCount() > 0;
        } catch (PDOException $e){
            throw new Exception('Erreur dans le modele : ' . $e->getMessage());
        }
    }

    public function login(): string
{
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    // 1. Champs vides
    if ($username === '' || $password === '') {
        return $this->showLogin('Remplis tous les champs.');
    }

    // 2. On cherche l'utilisateur par son pseudo
    $user = $this->model->findByUsername($username);

    // 3. On vérifie qu'il existe ET que le mot de passe correspond
    if ($user && $user['utilisateur_password'] === $password) {
        $_SESSION['user_id'] = $user['utilisateur_id'];
        $_SESSION['username'] = $user['utilisateur_username'];

        header('Location: index.php?page=home');
        exit;
    }

    // 4. Sinon, on réaffiche le formulaire avec une erreur
    return $this->showLogin('Pseudo ou mot de passe incorrect.');
}
}