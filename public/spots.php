<?php
require __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/functions.php';
require_once __DIR__ . '/../src/utils/constants.php';
require_once __DIR__ . '/../src/utils/auth.php';
require_once __DIR__ . '/../src/i18n/i18n.php';

use References\ReferencesManager;
use Spots\SpotsManager;

// Démarre la session (toutes les pages : l'en-tête affiche la personne connectée)
session_start();

// Langue : traitement du formulaire de langue (avant tout affichage),
// puis chargement des traductions
handleLanguageForm();
$language = getLanguage();
$translations = loadTranslation($language);

// Création des instances des managers
$spotsManager = new SpotsManager();
$referencesManager = new ReferencesManager();

// Liste des cantons pour le menu déroulant : [code => nom]
$cantons = $referencesManager->getCantons();

// Lecture des filtres envoyés par le formulaire (méthode GET : ils sont dans
// l'URL, ce qui permet de partager ou d'ajouter une recherche aux favoris du
// navigateur).
//
// Chaque valeur est vérifiée : seule une valeur connue est acceptée, sinon le
// filtre est ignoré (null). On ne fait jamais confiance aux données reçues.
$accommodationType = getQueryParameter('accommodation-type');
if (!in_array($accommodationType, ACCOMMODATION_TYPE_CODES)) {
    $accommodationType = null;
}

$cantonCode = getQueryParameter('canton');
if (!array_key_exists($cantonCode, $cantons)) {
    $cantonCode = null;
}

$price = getQueryParameter('price');
if (!in_array($price, PRICE_CODES)) {
    $price = null;
}

// Une case à cocher par équipement, nommée « amenity-<code> »
// (ex. : amenity-water). Une case cochée est présente dans l'URL.
$selectedAmenities = [];
foreach (AMENITY_CODES as $code) {
    if (getQueryParameter('amenity-' . $code) !== '') {
        $selectedAmenities[] = $code;
    }
}

// Recherche des lieux publiés correspondant aux filtres
$spots = $spotsManager->searchPublishedSpots($accommodationType, $cantonCode, $selectedAmenities, $price);
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<?php render('head', [
    'translations' => $translations,
    'title' => $translations['search']['title'] . " | site4night",
    'description' => "site4night - " . $translations['search']['description'],
]); ?>

<body>
    <?php render('header', ['translations' => $translations, 'language' => $language]); ?>

    <main>
        <h1><?= htmlspecialchars($translations['search']['heading']) ?></h1>

        <form class="filters" action="spots.php" method="GET">
            <div class="field">
                <label for="accommodation-type"><?= htmlspecialchars($translations['search']['accommodation_type']) ?></label>
                <select id="accommodation-type" name="accommodation-type">
                    <option value=""><?= htmlspecialchars($translations['search']['all']) ?></option>
                    <?php foreach (ACCOMMODATION_TYPE_CODES as $code) { ?>
                        <option value="<?= htmlspecialchars($code) ?>" <?php if ($accommodationType === $code) echo "selected"; ?>><?= htmlspecialchars($translations['accommodation_types'][$code]) ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="field">
                <label for="canton"><?= htmlspecialchars($translations['search']['canton']) ?></label>
                <select id="canton" name="canton">
                    <option value=""><?= htmlspecialchars($translations['search']['all']) ?></option>
                    <?php foreach ($cantons as $code => $name) { ?>
                        <option value="<?= htmlspecialchars($code) ?>" <?php if ($cantonCode === $code) echo "selected"; ?>><?= htmlspecialchars($name) ?></option>
                    <?php } ?>
                </select>
            </div>

            <fieldset class="field">
                <legend><?= htmlspecialchars($translations['search']['price']) ?></legend>
                <label>
                    <input type="radio" name="price" value="" <?php if ($price === null) echo "checked"; ?>>
                    <?= htmlspecialchars($translations['search']['all']) ?>
                </label>
                <?php foreach (PRICE_CODES as $code) { ?>
                    <label>
                        <input type="radio" name="price" value="<?= htmlspecialchars($code) ?>" <?php if ($price === $code) echo "checked"; ?>>
                        <?= htmlspecialchars($translations['prices'][$code]) ?>
                    </label>
                <?php } ?>
            </fieldset>

            <fieldset class="field">
                <legend><?= htmlspecialchars($translations['search']['amenities']) ?></legend>
                <?php foreach (AMENITY_CODES as $code) { ?>
                    <label>
                        <input type="checkbox" name="amenity-<?= htmlspecialchars($code) ?>" value="1" <?php if (in_array($code, $selectedAmenities)) echo "checked"; ?>>
                        <?= htmlspecialchars($translations['amenities'][$code]) ?>
                    </label>
                <?php } ?>
            </fieldset>

            <div class="actions">
                <button class="button" type="submit"><?= htmlspecialchars($translations['search']['submit']) ?></button>
                <a href="spots.php"><?= htmlspecialchars($translations['search']['reset']) ?></a>
            </div>
        </form>

        <h2>
            <?= count($spots) ?>
            <?php if (count($spots) > 1) { ?>
                <?= htmlspecialchars($translations['search']['result_many']) ?>
            <?php } else { ?>
                <?= htmlspecialchars($translations['search']['result_one']) ?>
            <?php } ?>
        </h2>

        <?php if (empty($spots)) { ?>
            <p><?= htmlspecialchars($translations['search']['no_results']) ?></p>
        <?php } else { ?>
            <div class="spot-grid">
                <?php foreach ($spots as $spot) { ?>
                    <?php render('spot-card', ['spot' => $spot, 'translations' => $translations]); ?>
                <?php } ?>
            </div>
        <?php } ?>
    </main>

    <?php render('footer', ['translations' => $translations]); ?>
</body>

</html>
