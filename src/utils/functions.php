<?php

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
