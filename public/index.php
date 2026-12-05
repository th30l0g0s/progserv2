<?php
require __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/functions.php';
require_once __DIR__ . '/../src/utils/constants.php';
require_once __DIR__ . '/../src/utils/auth.php';
require_once __DIR__ . '/../src/i18n/i18n.php';

use Spots\SpotsManager;

// Démarre la session (toutes les pages : l'en-tête affiche la personne connectée)
session_start();

// Langue : traitement du formulaire de langue (avant tout affichage),
// puis chargement des traductions
handleLanguageForm();
$language = getLanguage();
$translations = loadTranslation($language);

// Création d'une instance de SpotsManager
$spotsManager = new SpotsManager();

// Récupération des lieux publiés
$spots = $spotsManager->getPublishedSpots();
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<?php render('head', [
    'translations' => $translations,
    'title' => $translations['home']['title'] . " | site4night",
    'description' => "site4night - " . $translations['home']['description'],
]); ?>

<body>
    <?php render('header', ['translations' => $translations, 'language' => $language]); ?>

    <main>
        <section class="hero">
            <h1><?= htmlspecialchars($translations['home']['heading']) ?></h1>

            <p><?= htmlspecialchars($translations['home']['intro']) ?></p>

            <p><a class="button" href="./spots.php"><?= htmlspecialchars($translations['home']['search_button']) ?></a></p>
        </section>

        <section>
            <h2><?= htmlspecialchars($translations['home']['published_spots']) ?></h2>

            <?php if (empty($spots)) { ?>
                <p><?= htmlspecialchars($translations['home']['no_spots']) ?></p>
            <?php } else { ?>
                <div class="spot-grid">
                    <?php foreach ($spots as $spot) { ?>
                        <?php render('spot-card', ['spot' => $spot, 'translations' => $translations]); ?>
                    <?php } ?>
                </div>
            <?php } ?>
        </section>
    </main>

    <?php render('footer', ['translations' => $translations]); ?>
</body>

</html>
