<?php

/**
 * Lit un paramètre de l'URL (superglobale `$_GET`) sous forme de texte.
 *
 * Renvoie une chaîne vide si le paramètre est absent ou s'il n'est pas un texte
 * simple : une URL modifiée à la main comme `spots.php?canton[]=VD` envoie un
 * tableau, ce qui provoquerait une erreur plus loin dans le code.
 */
function getQueryParameter(string $name): string {
    if (!isset($_GET[$name]) || is_array($_GET[$name])) {
        return '';
    }

    return $_GET[$name];
}

/**
 * Lit un champ envoyé par un formulaire en méthode POST (superglobale
 * `$_POST`) sous forme de texte.
 *
 * Même principe que `getQueryParameter()` : renvoie une chaîne vide si le
 * champ est absent ou si un formulaire modifié envoie un tableau (`name[]=…`).
 */
function getPostParameter(string $name): string {
    if (!isset($_POST[$name]) || is_array($_POST[$name])) {
        return '';
    }

    return $_POST[$name];
}

/**
 * Affiche une partie d'interface (un "composant") stockée dans le dossier
 * `components`.
 * (repris du cours ProgServ2, chapitre 5)
 *
 * Les valeurs passées dans `$data` sont transformées en variables utilisables
 * directement dans le composant. Par exemple,
 * `render('head', ['title' => 'Accueil'])` met la variable `$title` à
 * disposition du fichier `components/head.php`.
 *
 * @param string $component Nom du fichier de vue, sans le dossier ni l'extension `.php`.
 * @param array $data Valeurs à mettre à disposition du composant.
 */
function render(string $component, array $data = []): void {
    // Le chemin est calculé avant `extract()` afin qu'une valeur de `$data` ne
    // puisse pas écraser la variable `$componentPath`.
    $componentPath = __DIR__ . '/../../components/' . $component . '.php';

    // `extract()` transforme les clés du tableau en variables locales à la
    // fonction. `EXTR_SKIP` empêche d'écraser les variables qui existent déjà.
    extract($data, EXTR_SKIP);

    // `require` et non `require_once`, afin de pouvoir afficher plusieurs fois
    // le même composant dans une même page.
    require $componentPath;
}
