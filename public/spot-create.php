<?php
require __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/functions.php';
require_once __DIR__ . '/../src/utils/constants.php';

use References\ReferencesManager;
use Spots\Spot;
use Spots\SpotsManager;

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
    foreach (ACCOMMODATION_TYPES as $code => $label) {
        if (getPostParameter('accommodation-' . $code) !== '') {
            $selectedAccommodationTypes[] = $code;
        }
    }

    foreach (AMENITIES as $code => $label) {
        if (getPostParameter('amenity-' . $code) !== '') {
            $selectedAmenities[] = $code;
        }
    }

    // 1. Validation des champs qui dépendent de listes ou d'un format.
    // On ne fait jamais confiance aux données reçues : la validation côté
    // client (attributs HTML) peut être contournée.
    if (empty($latitude) || !is_numeric($latitude)) {
        $errors[] = "La latitude doit être un nombre (ex. : 46.5197, avec un point).";
    }

    if (empty($longitude) || !is_numeric($longitude)) {
        $errors[] = "La longitude doit être un nombre (ex. : 6.6323, avec un point).";
    }

    // L'altitude est facultative, mais doit être un nombre entier si elle est remplie
    if ($altitude !== '' && filter_var($altitude, FILTER_VALIDATE_INT) === false) {
        $errors[] = "L'altitude doit être un nombre entier de mètres.";
    }

    if (!array_key_exists($price, PRICE_FILTERS)) {
        $errors[] = "Indiquez si le lieu est gratuit ou payant.";
    }

    if (!array_key_exists($cantonCode, $cantons)) {
        $errors[] = "Le canton est requis.";
    }

    if (!array_key_exists($accessTypeId, $accessTypeCodes)) {
        $errors[] = "Le type d'accès est requis.";
    }

    if (empty($selectedAccommodationTypes)) {
        $errors[] = "Choisissez au moins un type d'hébergement.";
    }

    // 2. Création de l'objet Spot : son constructeur vérifie le nom, la
    // description, les coordonnées et l'altitude (exception si invalide).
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
                null // auteur : sera l'utilisateur connecté (étape authentification)
            );

            $spot->setAccommodationTypes($selectedAccommodationTypes);
            $spot->setAmenities($selectedAmenities);
        } catch (InvalidArgumentException $e) {
            $errors[] = $e->getMessage();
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
            $errors[] = "Une erreur est survenue lors de l'enregistrement du lieu. Veuillez réessayer.";
        }
    }
}

// Message de confirmation après la redirection
$success = getQueryParameter('success') === '1';
?>

<!DOCTYPE html>
<html lang="fr">

<?php render('head', [
    'title' => "Proposer un lieu | site4night",
    'description' => "site4night - Proposer un nouveau lieu où passer la nuit",
]); ?>

<body>
    <?php render('header'); ?>

    <main>
        <h1>Proposer un lieu</h1>

        <?php if ($success) { ?>
            <p class="message success">
                Merci ! Votre lieu a été enregistré. Il sera visible après sa validation par un administrateur.
            </p>
        <?php } ?>

        <?php if (!empty($errors)) { ?>
            <div class="message error">
                <p>Le formulaire contient des erreurs :</p>
                <ul>
                    <?php foreach ($errors as $error) { ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>

        <form class="spot-form" action="spot-create.php" method="POST">
            <label for="name">Nom du lieu</label>
            <input
                type="text"
                id="name"
                name="name"
                value="<?= htmlspecialchars($name) ?>"
                minlength="<?= Spot::NAME_MIN_LENGTH ?>"
                maxlength="<?= Spot::NAME_MAX_LENGTH ?>"
                required>

            <label for="description">Description</label>
            <textarea
                id="description"
                name="description"
                rows="6"
                minlength="<?= Spot::DESCRIPTION_MIN_LENGTH ?>"
                maxlength="<?= Spot::DESCRIPTION_MAX_LENGTH ?>"
                required><?= htmlspecialchars($description) ?></textarea>

            <div class="row">
                <div>
                    <label for="latitude">Latitude</label>
                    <input
                        type="text"
                        id="latitude"
                        name="latitude"
                        value="<?= htmlspecialchars($latitude) ?>"
                        placeholder="46.5197"
                        required>
                </div>
                <div>
                    <label for="longitude">Longitude</label>
                    <input
                        type="text"
                        id="longitude"
                        name="longitude"
                        value="<?= htmlspecialchars($longitude) ?>"
                        placeholder="6.6323"
                        required>
                </div>
                <div>
                    <label for="altitude">Altitude en mètres (facultatif)</label>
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
                    <label for="canton">Canton</label>
                    <select id="canton" name="canton" required>
                        <option value="">Choisir un canton</option>
                        <?php foreach ($cantons as $code => $cantonName) { ?>
                            <option value="<?= htmlspecialchars($code) ?>" <?php if ($cantonCode === $code) echo "selected"; ?>><?= htmlspecialchars($cantonName) ?></option>
                        <?php } ?>
                    </select>
                </div>
                <div>
                    <label for="access-type">Accès</label>
                    <select id="access-type" name="access-type" required>
                        <option value="">Choisir un accès</option>
                        <?php foreach ($accessTypeCodes as $id => $code) { ?>
                            <option value="<?= htmlspecialchars($id) ?>" <?php if ($accessTypeId === (string) $id) echo "selected"; ?>><?= htmlspecialchars(ACCESS_TYPES[$code]) ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>

            <fieldset>
                <legend>Prix</legend>
                <?php foreach (PRICE_FILTERS as $code => $label) { ?>
                    <label>
                        <input type="radio" name="price" value="<?= htmlspecialchars($code) ?>" required <?php if ($price === $code) echo "checked"; ?>>
                        <?= htmlspecialchars($label) ?>
                    </label>
                <?php } ?>
            </fieldset>

            <fieldset>
                <legend>Types d'hébergement (au moins un)</legend>
                <?php foreach (ACCOMMODATION_TYPES as $code => $label) { ?>
                    <label>
                        <input type="checkbox" name="accommodation-<?= htmlspecialchars($code) ?>" value="1" <?php if (in_array($code, $selectedAccommodationTypes)) echo "checked"; ?>>
                        <?= htmlspecialchars($label) ?>
                    </label>
                <?php } ?>
            </fieldset>

            <fieldset>
                <legend>Équipements</legend>
                <?php foreach (AMENITIES as $code => $label) { ?>
                    <label>
                        <input type="checkbox" name="amenity-<?= htmlspecialchars($code) ?>" value="1" <?php if (in_array($code, $selectedAmenities)) echo "checked"; ?>>
                        <?= htmlspecialchars($label) ?>
                    </label>
                <?php } ?>
            </fieldset>

            <p class="warning">
                Vérifiez qu'il est permis de passer la nuit à cet endroit. Le lieu sera
                publié seulement après sa validation par un administrateur.
            </p>

            <button class="button" type="submit">Proposer ce lieu</button>
        </form>
    </main>

    <?php render('footer'); ?>
</body>

</html>
