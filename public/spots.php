<?php
require __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/functions.php';
require_once __DIR__ . '/../src/utils/constants.php';

use References\ReferencesManager;
use Spots\SpotsManager;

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
if (!array_key_exists($accommodationType, ACCOMMODATION_TYPES)) {
    $accommodationType = null;
}

$cantonCode = getQueryParameter('canton');
if (!array_key_exists($cantonCode, $cantons)) {
    $cantonCode = null;
}

$price = getQueryParameter('price');
if (!array_key_exists($price, PRICE_FILTERS)) {
    $price = null;
}

// Une case à cocher par équipement, nommée « amenity-<code> »
// (ex. : amenity-water). Une case cochée est présente dans l'URL.
$selectedAmenities = [];
foreach (AMENITIES as $code => $label) {
    if (getQueryParameter('amenity-' . $code) !== '') {
        $selectedAmenities[] = $code;
    }
}

// Recherche des lieux publiés correspondant aux filtres
$spots = $spotsManager->searchPublishedSpots($accommodationType, $cantonCode, $selectedAmenities, $price);
?>

<!DOCTYPE html>
<html lang="fr">

<?php render('head', [
    'title' => "Rechercher un lieu | site4night",
    'description' => "site4night - Rechercher un lieu où passer la nuit par type d'hébergement, canton, équipements et prix",
]); ?>

<body>
    <?php render('header'); ?>

    <main>
        <h1>Rechercher un lieu</h1>

        <form class="filters" action="spots.php" method="GET">
            <div class="field">
                <label for="accommodation-type">Type d'hébergement</label>
                <select id="accommodation-type" name="accommodation-type">
                    <option value="">Tous</option>
                    <?php foreach (ACCOMMODATION_TYPES as $code => $label) { ?>
                        <option value="<?= htmlspecialchars($code) ?>" <?php if ($accommodationType === $code) echo "selected"; ?>><?= htmlspecialchars($label) ?></option>
                    <?php } ?>
                </select>
            </div>

            <div class="field">
                <label for="canton">Canton</label>
                <select id="canton" name="canton">
                    <option value="">Tous</option>
                    <?php foreach ($cantons as $code => $name) { ?>
                        <option value="<?= htmlspecialchars($code) ?>" <?php if ($cantonCode === $code) echo "selected"; ?>><?= htmlspecialchars($name) ?></option>
                    <?php } ?>
                </select>
            </div>

            <fieldset class="field">
                <legend>Prix</legend>
                <label>
                    <input type="radio" name="price" value="" <?php if ($price === null) echo "checked"; ?>>
                    Tous
                </label>
                <?php foreach (PRICE_FILTERS as $code => $label) { ?>
                    <label>
                        <input type="radio" name="price" value="<?= htmlspecialchars($code) ?>" <?php if ($price === $code) echo "checked"; ?>>
                        <?= htmlspecialchars($label) ?>
                    </label>
                <?php } ?>
            </fieldset>

            <fieldset class="field">
                <legend>Équipements</legend>
                <?php foreach (AMENITIES as $code => $label) { ?>
                    <label>
                        <input type="checkbox" name="amenity-<?= htmlspecialchars($code) ?>" value="1" <?php if (in_array($code, $selectedAmenities)) echo "checked"; ?>>
                        <?= htmlspecialchars($label) ?>
                    </label>
                <?php } ?>
            </fieldset>

            <div class="actions">
                <button class="button" type="submit">Rechercher</button>
                <a href="spots.php">Réinitialiser</a>
            </div>
        </form>

        <h2>
            <?= count($spots) ?>
            <?php if (count($spots) > 1) { ?>lieux trouvés<?php } else { ?>lieu trouvé<?php } ?>
        </h2>

        <?php if (empty($spots)) { ?>
            <p>Aucun lieu ne correspond à ces critères. Essayez d'enlever un filtre.</p>
        <?php } else { ?>
            <div class="spot-grid">
                <?php foreach ($spots as $spot) { ?>
                    <?php render('spot-card', ['spot' => $spot]); ?>
                <?php } ?>
            </div>
        <?php } ?>
    </main>

    <?php render('footer'); ?>
</body>

</html>
