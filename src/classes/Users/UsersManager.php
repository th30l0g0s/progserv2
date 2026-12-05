<?php

namespace Users;

require_once __DIR__ . '/../../utils/autoloader.php';

use Database;

class UsersManager implements UsersManagerInterface {
    private $database;

    public function __construct() {
        $this->database = new Database();
    }

    public function getUserById(int $id): ?User {
        // Seules les colonnes utiles sont lues (jamais le mot de passe ici)
        $sql = "SELECT id, username, email, role, language FROM users WHERE id = :id";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':id', $id);
        $stmt->execute();

        $userData = $stmt->fetch();

        if (!$userData) {
            return null;
        }

        return $this->createUser($userData);
    }

    // Indique si un nom d'utilisateur est déjà pris (colonne UNIQUE)
    public function usernameExists(string $username): bool {
        $sql = "SELECT id FROM users WHERE username = :username";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':username', $username);
        $stmt->execute();

        return $stmt->fetch() !== false;
    }

    // Indique si une adresse e-mail est déjà utilisée (colonne UNIQUE)
    public function emailExists(string $email): bool {
        $sql = "SELECT id FROM users WHERE email = :email";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':email', $email);
        $stmt->execute();

        return $stmt->fetch() !== false;
    }

    /**
     * Ajoute un utilisateur et renvoie son identifiant.
     *
     * Le mot de passe est haché avec `password_hash()` avant d'être enregistré
     * (cours ProgServ2, chapitre 8) : la base ne contient jamais le mot de passe
     * en clair. `PASSWORD_DEFAULT` choisit l'algorithme recommandé par PHP.
     */
    public function addUser(User $user, string $password): int {
        $sql = "INSERT INTO users (username, email, password_hash, role, language)
                VALUES (:username, :email, :password_hash, :role, :language)";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':username', $user->getUsername());
        $stmt->bindValue(':email', $user->getEmail());
        $stmt->bindValue(':password_hash', password_hash($password, PASSWORD_DEFAULT));
        $stmt->bindValue(':role', $user->getRole());
        $stmt->bindValue(':language', $user->getLanguage());
        $stmt->execute();

        return $this->database->getPdo()->lastInsertId();
    }

    /**
     * Vérifie un nom d'utilisateur et un mot de passe.
     * Renvoie l'utilisateur si les deux sont corrects, sinon `null`.
     *
     * `password_verify()` compare le mot de passe saisi au hash enregistré
     * (cours ProgServ2, chapitre 8). Un compte désactivé (`is_active`) ne peut
     * pas se connecter.
     */
    public function authenticate(string $username, string $password): ?User {
        $sql = "SELECT id, username, email, password_hash, role, language
                FROM users
                WHERE username = :username AND is_active = TRUE";

        $stmt = $this->database->getPdo()->prepare($sql);
        $stmt->bindValue(':username', $username);
        $stmt->execute();

        $userData = $stmt->fetch();

        if (!$userData || !password_verify($password, $userData['password_hash'])) {
            return null;
        }

        return $this->createUser($userData);
    }

    // Crée un objet User à partir d'une ligne de la table `users`
    private function createUser(array $userData): User {
        return new User(
            $userData['id'],
            $userData['username'],
            $userData['email'],
            $userData['role'],
            $userData['language']
        );
    }
}
