# 🎵Collection_vinyles

**Sillon** est un site sur lequel tu mets les vinyle que tu possède pour les retrouver n'importe où.
C'est un **Projet Scolaire**, réalisé pendant le projet studio, qui avait pour but de créer un site complet fonctionnel avec une base donnée.

> Ce projet peut etres mener a etres modifier dans le future pour ajouter de nouvelle fonctionnalité

## Fonctionnalités

- **Page home** avec une description des fonctionnalité et des boutons de connexion et d'inscrption, si l'utilisateur est deja connécté il sera rediriger vers la page collection deirectement
- **Page Connexion** avec des input Nom d'utilisateur et Mot de passe pour se connecter et acceder a sa collection
- **Page Inscription**  avec un formulaire a remplir (nom complet, nom d'utilisateur, mot de passe et verification de mot de passe) une fois que l'utilisateur a remplie le formulaire il est rediriger vers la page connexion
- **Page Collection** est la ou l'on peut voir c'est vinyle possédé et en retirer de sa collection
- **Page Add** est la ou un utilisateur peux rajouter un vinyle a sa collection parmis une selection de vinyle

## Comment ca marche

L'inscription se fait grâce à la fonction presente dans modele utilisateur :

```
public function create(string $username, string $password, string $fullName): bool
    {
        try {
            $stmt = $this->db->prepare(
                'INSERT INTO utilisateur (utilisateur_username, utilisateur_password, full_name)
                VALUES (:username, :password, :full_name)'
            );

            return $stmt->execute([
                'username'  => $username,
                'password'  => $password,
                'full_name' => $fullName,
            ]);
        } catch (\PDOException $e) {
            throw new \Exception('Erreur dans le modèle : ' . $e->getMessage());
        }
    }
```

La Connexion se fait par ma fonction login() :

```
public function login(): string
    {
        $username = trim($_POST['username'] ?? '');
        $password = $_POST['password'] ?? '';

        if ($username === '' || $password === '') {
            return $this->showLogin('Remplis tous les champs.');
        }

        $user = $this->model->findByUsername($username);

        if ($user && $user['utilisateur_password'] === $password) {
            $_SESSION['user_id'] = $user['utilisateur_id'];
            $_SESSION['username'] = $user['utilisateur_username'];

            header('Location: index.php?page=home');
            exit;
        }

        return $this->showLogin('Pseudo ou mot de passe incorrect.');
    }
```

La recuperation des vinyle se fait par ma fonction findByUser() :
```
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
```

## Technologie

- **PHP 8.23**
- **CSS3** (dispay: flex, grid)
- **SQL**

## Direction Artistique

| code | utilisation |
|---|---|
| #EFE6D2 | Background principale |
| #F8F2E4 | Surface |
| #141414 | Texte |
| #6E6557 | text muted |
| #C8372D | Couleur des bouton principaux |
| #E3A72F | accent 2 |
| #D9703A | accent 3 |

## Structure du projet

```
Collection_vinyles/
├── public/
│   ├── assets/
│   │   ├── css/
│   │   │   └── style.css
│   │   └── img/
│   │       └── covers/
│   └── index.php
├── src/
│   ├── controllers/
│   │   ├── utilisateurController.php
│   │   └── vinyleController.php
│   ├── models/
│   │   ├── baseModel.php
│   │   ├── utilisateur.php
│   │   └── vinyle.php
│   └── utils/
│       ├── Database.php
│       └── ViewRenderer.php
├── views/
│   ├── layout.php
│   ├── home.php
│   ├── login.php
│   ├── signUp.php
│   ├── collection.php
│   └── add.php
├── vendor/
├── composer.json
└── script.sql

```

## 📄 Licence

Distribué sous licence **GNU GPLv3**.

## 👤 Auteur

**Teddy Rouvray** ([@teddylvrai](https://github.com/teddylvrai)) : étudiant en développement web.