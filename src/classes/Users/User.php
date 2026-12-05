<?php

namespace Users;

/**
 * Utilisateur (table `users`).
 *
 * L'objet ne contient jamais le mot de passe, ni en clair ni haché : le
 * hachage et la vérification sont faits par UsersManager, au moment de
 * l'enregistrement et de la connexion.
 */
class User {
    // Rôles possibles
    const ROLE_USER = 'user';
    const ROLE_ADMIN = 'admin';

    // Règles de validation (mêmes limites que les colonnes de la table `users`)
    const USERNAME_MIN_LENGTH = 3;
    const USERNAME_MAX_LENGTH = 50;
    const EMAIL_MAX_LENGTH = 255;
    const PASSWORD_MIN_LENGTH = 8;

    // Propriétés privées pour assurer l'encapsulation
    private ?int $id;
    private string $username;
    private string $email;
    private string $role;
    private string $language;

    // Constructeur pour initialiser l'objet, avec validation des valeurs
    // (même principe que la classe Spot)
    public function __construct(?int $id, string $username, string $email, string $role, string $language) {
        if (strlen($username) < self::USERNAME_MIN_LENGTH || strlen($username) > self::USERNAME_MAX_LENGTH) {
            throw new \InvalidArgumentException("Le nom d'utilisateur doit contenir entre " . self::USERNAME_MIN_LENGTH . " et " . self::USERNAME_MAX_LENGTH . " caractères.");
        }

        if (strlen($email) > self::EMAIL_MAX_LENGTH || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new \InvalidArgumentException("L'adresse e-mail est invalide.");
        }

        if (!in_array($role, [self::ROLE_USER, self::ROLE_ADMIN])) {
            throw new \InvalidArgumentException("Le rôle est invalide.");
        }

        if (!in_array($language, SUPPORTED_LANGUAGES)) {
            throw new \InvalidArgumentException("La langue est invalide.");
        }

        $this->id = $id;
        $this->username = $username;
        $this->email = $email;
        $this->role = $role;
        $this->language = $language;
    }

    // Getters pour accéder aux propriétés
    public function getId(): ?int {
        return $this->id;
    }

    public function getUsername(): string {
        return $this->username;
    }

    public function getEmail(): string {
        return $this->email;
    }

    public function getRole(): string {
        return $this->role;
    }

    public function getLanguage(): string {
        return $this->language;
    }

    public function isAdmin(): bool {
        return $this->role === self::ROLE_ADMIN;
    }
}
