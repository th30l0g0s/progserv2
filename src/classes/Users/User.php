<?php

namespace Users;

/**
 * Utilisateur (table `users`).
 *
 * Version minimale : seules les informations publiques sont lues pour le
 * moment (afficher l'auteur d'un avis). Le mot de passe, la création de compte
 * et la connexion seront ajoutés à l'étape « Sessions et authentification ».
 */
class User {
    // Rôles possibles
    const ROLE_USER = 'user';
    const ROLE_ADMIN = 'admin';

    // Propriétés privées pour assurer l'encapsulation
    private ?int $id;
    private string $username;
    private string $email;
    private string $role;
    private string $language;

    // Constructeur pour initialiser l'objet
    public function __construct(?int $id, string $username, string $email, string $role, string $language) {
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
}
