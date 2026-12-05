<?php
require __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/functions.php';
require_once __DIR__ . '/../src/utils/constants.php';
require_once __DIR__ . '/../src/utils/auth.php';
require_once __DIR__ . '/../src/i18n/i18n.php';

// Démarre la session
session_start();

// Langue : traitement du formulaire de langue (avant tout affichage),
// puis chargement des traductions
handleLanguageForm();
$language = getLanguage();
$translations = loadTranslation($language);

// Une personne non connectée est d'abord envoyée vers la connexion
// (même principe que 403.php dans l'exemple du cours)
requireLogin();

// Accès refusé : code HTTP 403 « Forbidden »
http_response_code(403);
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<?php render('head', [
    'translations' => $translations,
    'title' => $translations['forbidden']['title'] . " | site4night",
]); ?>

<body>
    <?php render('header', ['translations' => $translations, 'language' => $language]); ?>

    <main>
        <h1><?= htmlspecialchars($translations['forbidden']['heading']) ?></h1>
        <p><?= htmlspecialchars($translations['forbidden']['text']) ?></p>
        <p><a href="./index.php"><?= htmlspecialchars($translations['forbidden']['back']) ?></a></p>
    </main>

    <?php render('footer', ['translations' => $translations]); ?>
</body>

</html>
