<?php
// Gestion de la langue de l'interface (i18n).
// D'après le cours ProgServ2, chapitre 7 : exemple « Gestion des langues avec
// des cookies » (load-translation.php) et contenu principal (vérification de
// la langue du cookie avec une liste de langues autorisées).
//
// La langue choisie est mémorisée dans un cookie. Seule l'interface est
// traduite : le contenu saisi par les utilisateurs reste dans sa langue.

// Constantes
const LANGUAGE_COOKIE_NAME = 'language';
const LANGUAGE_COOKIE_LIFETIME = 30 * 24 * 60 * 60; // 30 jours
const DEFAULT_LANGUAGE = 'fr';
const SUPPORTED_LANGUAGES = ['fr', 'en'];

/**
 * Renvoie la langue choisie par la personne (cookie), ou la langue par défaut.
 *
 * Le cookie est envoyé par le navigateur : sa valeur peut être modifiée à la
 * main. Elle n'est donc acceptée que si elle fait partie des langues
 * autorisées. Sans cette vérification, une valeur comme `../../config/x`
 * permettrait de charger un autre fichier que les traductions (le chemin du
 * fichier est construit avec la langue).
 */
function getLanguage(): string {
    $language = $_COOKIE[LANGUAGE_COOKIE_NAME] ?? DEFAULT_LANGUAGE;

    if (!in_array($language, SUPPORTED_LANGUAGES)) {
        $language = DEFAULT_LANGUAGE;
    }

    return $language;
}

/**
 * Charge le fichier de traduction d'une langue autorisée.
 * Chaque fichier renvoie un tableau associatif (`return [...]`).
 *
 * `require` et non `require_once` : avec `require_once`, un deuxième appel
 * renverrait `true` au lieu du tableau.
 */
function loadTranslation(string $language): array {
    if (!in_array($language, SUPPORTED_LANGUAGES)) {
        $language = DEFAULT_LANGUAGE;
    }

    return require __DIR__ . "/translations/{$language}.php";
}

/**
 * Traite le formulaire de choix de la langue (présent dans l'en-tête de
 * toutes les pages). À appeler en haut de chaque page, avant tout affichage :
 * `setcookie()` et `header()` envoient des en-têtes HTTP.
 *
 * Le formulaire est envoyé à la page courante. Après l'enregistrement du
 * cookie, la personne est redirigée vers cette même page (même principe que
 * l'exemple du cours), en conservant les paramètres de l'URL (ex. : filtres
 * de recherche, `?id=3`). Le nom de la page est lu avec `basename()` : la
 * redirection reste donc toujours sur ce site.
 */
function handleLanguageForm(): void {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !isset($_POST['language'])) {
        return;
    }

    $language = getPostParameter('language');

    if (in_array($language, SUPPORTED_LANGUAGES)) {
        setcookie(LANGUAGE_COOKIE_NAME, $language, time() + LANGUAGE_COOKIE_LIFETIME, '/');
    }

    $page = basename($_SERVER['SCRIPT_NAME']);

    if (!empty($_SERVER['QUERY_STRING'])) {
        $page .= '?' . $_SERVER['QUERY_STRING'];
    }

    header('Location: ' . $page);
    exit();
}
