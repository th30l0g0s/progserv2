<?php
// Authentification et autorisation (cours ProgServ2, chapitre 8).
//
// Les vérifications du cours (exemple « Gestion des sessions » : private.php,
// admin.php, 403.php) sont regroupées dans des fonctions, pour ne pas les
// recopier dans chaque page.
//
// Chaque page appelle `session_start()` avant ces fonctions. Après la
// connexion, la session contient : user_id, username, role.

/**
 * Indique si une personne est connectée.
 */
function isLoggedIn(): bool {
    return isset($_SESSION['user_id']);
}

/**
 * Indique si la personne connectée est administratrice.
 */
function isAdmin(): bool {
    return isLoggedIn() && $_SESSION['role'] === 'admin';
}

/**
 * Page réservée aux personnes connectées : sinon, redirection vers la page de
 * connexion (même principe que private.php dans l'exemple du cours).
 */
function requireLogin(): void {
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit();
    }
}

/**
 * Page réservée aux administrateurs : redirection vers la connexion si
 * personne n'est connecté, vers la page 403 si la personne n'a pas le rôle
 * administrateur (même principe que admin.php dans l'exemple du cours).
 */
function requireAdmin(): void {
    requireLogin();

    if (!isAdmin()) {
        header('Location: 403.php');
        exit();
    }
}
