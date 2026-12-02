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

        return new User(
            $userData['id'],
            $userData['username'],
            $userData['email'],
            $userData['role'],
            $userData['language']
        );
    }
}
