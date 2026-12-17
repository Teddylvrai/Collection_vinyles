<?php

declare(strict_types=1);

namespace App\models;

use PDO;
use PDOException;
use Exception;

class vinyle extends BaseModel {
    public function addNew(string $title, string $author, int $length): bool
    {
        try{
            $stmt = $this->db->prepare("INSERT INTO vinyles (title, author, length) VALUES (:title, :author, :length)");
            return $stmt->execute([
            'title' => $title,
            'author' => $author,
            'length' => $length
        ]);
        } catch (PDOException $e){
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }  
    }

    public function findByUser(int $userId): array
    {
        try {
            $stmt = $this->db->prepare(
                'SELECT v.vinyle_id, v.title, v.author, v.cover
                FROM utilisateur_vinyles uv
                JOIN vinyles v ON v.vinyle_id = uv.vinyle_id
                WHERE uv.utilisateur_id = :id'
            );
            $stmt->execute(['id' => $userId]);

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function findAll(): array{
        try{
            $stmt = $this->db->prepare('SELECT * FROM vinyles');
            $stmt->execute();

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (PDOException $e){
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function isInCollection(int $userId, int $vinyleId): bool
    {
        try {
            $stmt = $this->db->prepare(
                'SELECT 1 FROM utilisateur_vinyles WHERE utilisateur_id = :u AND vinyle_id = :v'
            );
            $stmt->execute(['u' => $userId, 'v' => $vinyleId]);

            return (bool) $stmt->fetchColumn();
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function addToCollection(int $userId, int $vinyleId): bool
    {
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO utilisateur_vinyles (utilisateur_id, vinyle_id) VALUES (:u, :v)'
            );

            return $stmt->execute([
                'u' => $userId,
                'v' => $vinyleId,
            ]);
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function findNotOwnedByUser(int $userId): array
    {
        try {
            $stmt = $this->db->prepare('SELECT * FROM vinyles WHERE vinyle_id NOT IN (SELECT vinyle_id FROM utilisateur_vinyles WHERE utilisateur_id = :id)ORDER BY title');
            $stmt->execute(['id' => $userId]);

            return $stmt->fetchAll(\PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }

    public function removeOne(int $userId, int $vinyleId): bool
    {
        try {
            $stmt = $this->db->prepare('DELETE FROM utilisateur_vinyles WHERE utilisateur_id = :id AND vinyle_id = :vinyle_id');
            return $stmt->execute([
                'id'        => $userId,
                'vinyle_id' => $vinyleId,
            ]);
        } catch (PDOException $e){
            throw new Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }
}