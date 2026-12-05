<?php
require __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/functions.php';
require_once __DIR__ . '/../src/utils/constants.php';
require_once __DIR__ . '/../src/utils/auth.php';
require_once __DIR__ . '/../src/i18n/i18n.php';

use References\ReferencesManager;
use Reviews\Review;
use Reviews\ReviewsManager;
use Spots\Spot;
use Spots\SpotsManager;
use Users\UsersManager;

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
$reviewsManager = new ReviewsManager();
$usersManager = new UsersManager();

// Lecture de l'identifiant du lieu dans l'URL (ex. : spot.php?id=1).
// `filter_var()` renvoie l'entier, ou `false` si la valeur n'est pas un entier.
$spotId = filter_var(getQueryParameter('id'), FILTER_VALIDATE_INT);

// Valeurs par défaut (remplies plus bas si le lieu existe)
$spot = null;
$cantons = [];
$accessTypeCode = null;
$reviews = [];
$averageRating = null;

if ($spotId !== false) {
    $spot = $spotsManager->getSpotById($spotId);
}

// Un lieu inexistant, en attente ou refusé n'est pas visible publiquement.
// (Les administrateurs voient les lieux en attente dans admin-spots.php.)
if ($spot === null || $spot->getStatus() !== Spot::STATUS_PUBLISHED) {
    // Code HTTP 404 : « page introuvable »
    http_response_code(404);
    $spot = null;
}

if ($spot !== null) {
    // Informations liées au lieu
    $cantons = $referencesManager->getCantons();
    $accessTypeCodes = $referencesManager->getAccessTypeCodes();
    $accessTypeCode = $accessTypeCodes[$spot->getAccessTypeId()];

    // Avis et note moyenne (calculée, jamais stockée)
    $reviews = $reviewsManager->getReviewsBySpotId($spot->getId());
    $averageRating = $reviewsManager->getAverageRating($reviews);
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<?php if ($spot === null) { ?>
    <?php render('head', [
        'translations' => $translations,
        'title' => $translations['spot']['not_found_title'] . " | site4night",
    ]); ?>
<?php } else { ?>
    <?php render('head', [
        'translations' => $translations,
        'title' => $spot->getName() . " | site4night",
        'description' => "site4night - " . $spot->getName() . " (" . $cantons[$spot->getCantonCode()] . ")",
    ]); ?>
<?php } ?>

<body>
    <?php render('header', ['translations' => $translations, 'language' => $language]); ?>

    <main>
        <p><a href="./spots.php"><?= htmlspecialchars($translations['spot']['back']) ?></a></p>

        <?php if ($spot === null) { ?>
            <h1><?= htmlspecialchars($translations['spot']['not_found_title']) ?></h1>
            <p><?= htmlspecialchars($translations['spot']['not_found_text']) ?></p>
        <?php } else { ?>
            <h1><?= htmlspecialchars($spot->getName()) ?></h1>

            <p class="meta">
                <?= htmlspecialchars($cantons[$spot->getCantonCode()]) ?>
                · <?php if ($spot->isFree()) { ?><?= htmlspecialchars($translations['prices']['free']) ?><?php } else { ?><?= htmlspecialchars($translations['prices']['paid']) ?><?php } ?>
                ·
                <?php if ($averageRating === null) { ?>
                    <?= htmlspecialchars($translations['spot']['no_reviews_yet']) ?>
                <?php } else { ?>
                    ★ <?= htmlspecialchars($averageRating) ?> / <?= Review::MAX_RATING ?>
                    (<?= count($reviews) ?> <?= htmlspecialchars($translations['spot']['reviews_count']) ?>)
                <?php } ?>
            </p>

            <aside class="warning">
                <strong><?= htmlspecialchars($translations['spot']['warning_label']) ?></strong>
                <?= htmlspecialchars($translations['spot']['warning']) ?>
            </aside>

            <section>
                <h2><?= htmlspecialchars($translations['spot']['description']) ?></h2>
                <?php // nl2br() conserve les retours à la ligne saisis ; appliqué APRÈS l'échappement ?>
                <p><?= nl2br(htmlspecialchars($spot->getDescription())) ?></p>
            </section>

            <section>
                <h2><?= htmlspecialchars($translations['spot']['information']) ?></h2>

                <table class="details">
                    <tbody>
                    <tr>
                        <th scope="row"><?= htmlspecialchars($translations['spot']['coordinates']) ?></th>
                        <td><?= htmlspecialchars($spot->getLatitude()) ?>, <?= htmlspecialchars($spot->getLongitude()) ?></td>
                    </tr>

                    <tr>
                        <th scope="row"><?= htmlspecialchars($translations['spot']['altitude']) ?></th>
                        <td>
                        <?php if ($spot->getAltitude() === null) { ?>
                            <?= htmlspecialchars($translations['spot']['altitude_unknown']) ?>
                        <?php } else { ?>
                            <?= htmlspecialchars($spot->getAltitude()) ?> m
                        <?php } ?>
                    </td>
                    </tr>

                    <tr>
                        <th scope="row"><?= htmlspecialchars($translations['spot']['access']) ?></th>
                        <td><?= htmlspecialchars($translations['access_types'][$accessTypeCode]) ?></td>
                    </tr>

                    <tr>
                        <th scope="row"><?= htmlspecialchars($translations['spot']['accommodation_types']) ?></th>
                        <td>
                        <?php foreach ($spot->getAccommodationTypes() as $code) { ?>
                            <span class="badge"><?= htmlspecialchars($translations['accommodation_types'][$code]) ?></span>
                        <?php } ?>
                    </td>
                    </tr>

                    <tr>
                        <th scope="row"><?= htmlspecialchars($translations['spot']['amenities']) ?></th>
                        <td>
                        <?php if (empty($spot->getAmenities())) { ?>
                            <?= htmlspecialchars($translations['spot']['no_amenities']) ?>
                        <?php } else { ?>
                            <?php foreach ($spot->getAmenities() as $code) { ?>
                                <span class="badge"><?= htmlspecialchars($translations['amenities'][$code]) ?></span>
                            <?php } ?>
                        <?php } ?>
                    </td>
                    </tr>
                    </tbody>
                </table>
            </section>

            <section>
                <h2><?= htmlspecialchars($translations['spot']['reviews']) ?></h2>

                <?php if (empty($reviews)) { ?>
                    <p><?= htmlspecialchars($translations['spot']['no_reviews']) ?></p>
                <?php } else { ?>
                    <?php foreach ($reviews as $review) { ?>
                        <?php $author = $usersManager->getUserById($review->getUserId()); ?>

                        <article class="review">
                            <p class="meta">
                                <strong>★ <?= htmlspecialchars($review->getRating()) ?> / <?= Review::MAX_RATING ?></strong>
                                · <?= htmlspecialchars($author !== null ? $author->getUsername() : $translations['spot']['deleted_user']) ?>
                                · <?= htmlspecialchars($translations['spot']['visited_on']) ?> <?= htmlspecialchars($review->getVisitDate()->format('d.m.Y')) ?>
                            </p>
                            <p><?= nl2br(htmlspecialchars($review->getComment())) ?></p>
                        </article>
                    <?php } ?>
                <?php } ?>
            </section>
        <?php } ?>
    </main>

    <?php render('footer', ['translations' => $translations]); ?>
</body>

</html>
