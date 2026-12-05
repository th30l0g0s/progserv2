<?php
require __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/functions.php';
require_once __DIR__ . '/../src/utils/constants.php';
require_once __DIR__ . '/../src/utils/auth.php';
require_once __DIR__ . '/../src/i18n/i18n.php';

use References\ReferencesManager;
use Spots\Spot;
use Spots\SpotsManager;

// Démarre la session (toutes les pages : l'en-tête affiche la personne connectée)
session_start();

// Langue : traitement du formulaire de langue (avant tout affichage),
// puis chargement des traductions.
// handleLanguageForm() s'arrête (exit) si c'est le formulaire de langue qui a
// été envoyé : le formulaire du lieu ci-dessous n'est donc pas traité.
handleLanguageForm();
$language = getLanguage();
$translations = loadTranslation($language);

// Page réservée aux personnes connectées (sinon : page de connexion)
requireLogin();

// Messages d'erreur dans la langue choisie
$errorMessages = $translations['spot_form']['errors'];

// Création des instances des managers
$spotsManager = new SpotsManager();
$referencesManager = new ReferencesManager();

// Listes des valeurs autorisées, lues dans la base de données
$cantons = $referencesManager->getCantons();               // [code => nom]
$accessTypeCodes = $referencesManager->getAccessTypeCodes(); // [id => code]

// Valeurs par défaut du formulaire (vides au premier affichage)
$name = '';
$description = '';
$latitude = '';
$longitude = '';
$altitude = '';
$price = '';
$cantonCode = '';
$accessTypeId = '';
$selectedAccommodationTypes = [];
$selectedAmenities = [];

$errors = [];

// Gère la soumission du formulaire
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    // Récupération des données du formulaire.
    // getPostParameter() renvoie toujours un texte, même si le formulaire a été
    // modifié pour envoyer un tableau.
    $name = getPostParameter('name');
    $description = getPostParameter('description');
    $latitude = getPostParameter('latitude');
    $longitude = getPostParameter('longitude');
    $altitude = getPostParameter('altitude');
    $price = getPostParameter('price');
    $cantonCode = getPostParameter('canton');
    $accessTypeId = getPostParameter('access-type');

    // Une case à cocher par type et par équipement (ex. : accommodation-tent).
    // Seuls les codes connus sont parcourus : un code inventé est ignoré.
    foreach (ACCOMMODATION_TYPE_CODES as $code) {
        if (getPostParameter('accommodation-' . $code) !== '') {
            $selectedAccommodationTypes[] = $code;
        }
    }

    foreach (AMENITY_CODES as $code) {
        if (getPostParameter('amenity-' . $code) !== '') {
            $selectedAmenities[] = $code;
        }
    }

    // 1. Validation de tous les champs, avec des messages traduits.
    // On ne fait jamais confiance aux données reçues : la validation côté
    // client (attributs HTML) peut être contournée.
    // Les limites sont les constantes de la classe Spot : une seule source.
    if (strlen($name) < Spot::NAME_MIN_LENGTH || strlen($name) > Spot::NAME_MAX_LENGTH) {
        $errors[] = $errorMessages['name_length'] . ' ' . Spot::NAME_MIN_LENGTH . ' ' . $errorMessages['and'] . ' ' . Spot::NAME_MAX_LENGTH . ' ' . $errorMessages['characters'] . '.';
    }

    if (strlen($description) < Spot::DESCRIPTION_MIN_LENGTH || strlen($description) > Spot::DESCRIPTION_MAX_LENGTH) {
        $errors[] = $errorMessages['description_length'] . ' ' . Spot::DESCRIPTION_MIN_LENGTH . ' ' . $errorMessages['and'] . ' ' . Spot::DESCRIPTION_MAX_LENGTH . ' ' . $errorMessages['characters'] . '.';
    }

    if (!is_numeric($latitude) || $latitude < Spot::LATITUDE_MIN || $latitude > Spot::LATITUDE_MAX) {
        $errors[] = $errorMessages['latitude'] . ' ' . Spot::LATITUDE_MIN . ' ' . $errorMessages['and'] . ' ' . Spot::LATITUDE_MAX . '.';
    }

    if (!is_numeric($longitude) || $longitude < Spot::LONGITUDE_MIN || $longitude > Spot::LONGITUDE_MAX) {
        $errors[] = $errorMessages['longitude'] . ' ' . Spot::LONGITUDE_MIN . ' ' . $errorMessages['and'] . ' ' . Spot::LONGITUDE_MAX . '.';
    }

    // L'altitude est facultative, mais doit être un nombre entier valide si elle est remplie
    if ($altitude !== '') {
        if (filter_var($altitude, FILTER_VALIDATE_INT) === false || $altitude < Spot::ALTITUDE_MIN || $altitude > Spot::ALTITUDE_MAX) {
            $errors[] = $errorMessages['altitude'] . ' ' . Spot::ALTITUDE_MIN . ' ' . $errorMessages['and'] . ' ' . Spot::ALTITUDE_MAX . '.';
        }
    }

    if (!in_array($price, PRICE_CODES)) {
        $errors[] = $errorMessages['price'];
    }

    if (!array_key_exists($cantonCode, $cantons)) {
        $errors[] = $errorMessages['canton'];
    }

    if (!array_key_exists($accessTypeId, $accessTypeCodes)) {
        $errors[] = $errorMessages['access'];
    }

    if (empty($selectedAccommodationTypes)) {
        $errors[] = $errorMessages['accommodation_types'];
    }

    // 2. Création de l'objet Spot. Son constructeur vérifie à nouveau les
    // valeurs (sécurité supplémentaire) ; ses messages ne sont pas traduits,
    // un message général traduit est donc affiché s'il refuse une valeur.
    if (empty($errors)) {
        try {
            $spot = new Spot(
                null,
                $name,
                $description,
                (float) $latitude,
                (float) $longitude,
                $altitude === '' ? null : (int) $altitude,
                $price === 'free',
                $cantonCode,
                (int) $accessTypeId,
                Spot::STATUS_PENDING, // un nouveau lieu attend la validation d'un administrateur
                null,
                $_SESSION['user_id'] // auteur : la personne connectée
            );

            $spot->setAccommodationTypes($selectedAccommodationTypes);
            $spot->setAmenities($selectedAmenities);
        } catch (InvalidArgumentException $e) {
            $errors[] = $errorMessages['invalid'];
        }
    }

    // 3. S'il n'y a pas d'erreurs, ajout du lieu dans la base de données
    if (empty($errors)) {
        try {
            $spotsManager->addSpot($spot);

            // Redirection (le rechargement de la page ne renvoie pas le formulaire)
            header("Location: spot-create.php?success=1");
            exit();
        } catch (PDOException $e) {
            // Le message technique de la base n'est pas affiché : il pourrait
            // révéler des informations sur sa structure.
            $errors[] = $errorMessages['save'];
        }
    }
}

// Message de confirmation après la redirection
$success = getQueryParameter('success') === '1';
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<?php render('head', [
    'translations' => $translations,
    'title' => $translations['spot_form']['title'] . " | site4night",
    'description' => "site4night - " . $translations['spot_form']['description'],
]); ?>

<body>
    <?php render('header', ['translations' => $translations, 'language' => $language]); ?>

    <main>
        <h1><?= htmlspecialchars($translations['spot_form']['heading']) ?></h1>

        <?php if ($success) { ?>
            <p class="message success">
                <?= htmlspecialchars($translations['spot_form']['success']) ?>
            </p>
        <?php } ?>

        <?php if (!empty($errors)) { ?>
            <div class="message error">
                <p><?= htmlspecialchars($translations['spot_form']['errors_intro']) ?></p>
                <ul>
                    <?php foreach ($errors as $error) { ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>

        <form class="spot-form" action="spot-create.php" method="POST">
            <label for="name"><?= htmlspecialchars($translations['spot_form']['name']) ?></label>
            <input
                type="text"
                id="name"
                name="name"
                value="<?= htmlspecialchars($name) ?>"
                minlength="<?= Spot::NAME_MIN_LENGTH ?>"
                maxlength="<?= Spot::NAME_MAX_LENGTH ?>"
                required>

            <label for="description"><?= htmlspecialchars($translations['spot_form']['description_field']) ?></label>
            <textarea
                id="description"
                name="description"
                rows="6"
                minlength="<?= Spot::DESCRIPTION_MIN_LENGTH ?>"
                maxlength="<?= Spot::DESCRIPTION_MAX_LENGTH ?>"
                required><?= htmlspecialchars($description) ?></textarea>

            <div class="row">
                <div>
                    <label for="latitude"><?= htmlspecialchars($translations['spot_form']['latitude']) ?></label>
                    <input
                        type="text"
                        id="latitude"
                        name="latitude"
                        value="<?= htmlspecialchars($latitude) ?>"
                        placeholder="46.5197"
                        required>
                </div>
                <div>
                    <label for="longitude"><?= htmlspecialchars($translations['spot_form']['longitude']) ?></label>
                    <input
                        type="text"
                        id="longitude"
                        name="longitude"
                        value="<?= htmlspecialchars($longitude) ?>"
                        placeholder="6.6323"
                        required>
                </div>
                <div>
                    <label for="altitude"><?= htmlspecialchars($translations['spot_form']['altitude']) ?></label>
                    <input
                        type="number"
                        id="altitude"
                        name="altitude"
                        value="<?= htmlspecialchars($altitude) ?>"
                        min="<?= Spot::ALTITUDE_MIN ?>"
                        max="<?= Spot::ALTITUDE_MAX ?>">
                </div>
            </div>

            <div class="row">
                <div>
                    <label for="canton"><?= htmlspecialchars($translations['spot_form']['canton']) ?></label>
                    <select id="canton" name="canton" required>
                        <option value=""><?= htmlspecialchars($translations['spot_form']['choose_canton']) ?></option>
                        <?php foreach ($cantons as $code => $cantonName) { ?>
                            <option value="<?= htmlspecialchars($code) ?>" <?php if ($cantonCode === $code) echo "selected"; ?>><?= htmlspecialchars($cantonName) ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div>
                    <label for="access-type"><?= htmlspecialchars($translations['spot_form']['access']) ?></label>
                    <select id="access-type" name="access-type" required>
                        <option value=""><?= htmlspecialchars($translations['spot_form']['choose_access']) ?></option>
                        <?php foreach ($accessTypeCodes as $id => $code) { ?>
                            <option value="<?= htmlspecialchars($id) ?>" <?php if ($accessTypeId === (string) $id) echo "selected"; ?>><?= htmlspecialchars($translations['access_types'][$code]) ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <fieldset>
                <legend><?= htmlspecialchars($translations['spot_form']['price']) ?></legend>
                <?php foreach (PRICE_CODES as $code) { ?>
                    <label>
                        <input type="radio" name="price" value="<?= htmlspecialchars($code) ?>" required <?php if ($price === $code) echo "checked"; ?>>
                        <?= htmlspecialchars($translations['prices'][$code]) ?>
                    </label>
                <?php } ?>
            </fieldset>

            <fieldset>
                <legend><?= htmlspecialchars($translations['spot_form']['accommodation_types']) ?></legend>
                <?php foreach (ACCOMMODATION_TYPE_CODES as $code) { ?>
                    <label>
                        <input type="checkbox" name="accommodation-<?= htmlspecialchars($code) ?>" value="1" <?php if (in_array($code, $selectedAccommodationTypes)) echo "checked"; ?>>
                        <?= htmlspecialchars($translations['accommodation_types'][$code]) ?>
                    </label>
                <?php } ?>
            </fieldset>

            <fieldset>
                <legend><?= htmlspecialchars($translations['spot_form']['amenities']) ?></legend>
                <?php foreach (AMENITY_CODES as $code) { ?>
                    <label>
                        <input type="checkbox" name="amenity-<?= htmlspecialchars($code) ?>" value="1" <?php if (in_array($code, $selectedAmenities)) echo "checked"; ?>>
                        <?= htmlspecialchars($translations['amenities'][$code]) ?>
                    </label>
                <?php } ?>
            </fieldset>

            <p class="warning">
                <?= htmlspecialchars($translations['spot_form']['warning']) ?>
            </p>

            <button class="button" type="submit"><?= htmlspecialchars($translations['spot_form']['submit']) ?></button>
        </form>
    </main>

    <?php render('footer', ['translations' => $translations]); ?>
</body>

</html>
