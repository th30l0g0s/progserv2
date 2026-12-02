<?php
require __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/functions.php';
require_once __DIR__ . '/../src/utils/constants.php';

use References\ReferencesManager;
use Reviews\Review;
use Reviews\ReviewsManager;
use Spots\Spot;
use Spots\SpotsManager;
use Users\UsersManager;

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
// (L'auteur et l'administrateur pourront le voir après l'étape d'authentification.)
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
<html lang="fr">

<?php if ($spot === null) { ?>
    <?php render('head', ['title' => "Lieu introuvable | site4night"]); ?>
<?php } else { ?>
    <?php render('head', [
        'title' => $spot->getName() . " | site4night",
        'description' => "site4night - " . $spot->getName() . " (" . $cantons[$spot->getCantonCode()] . ")",
    ]); ?>
<?php } ?>

<body>
    <?php render('header'); ?>

    <main>
        <p><a href="./spots.php">← Retour à la recherche</a></p>

        <?php if ($spot === null) { ?>
            <h1>Lieu introuvable</h1>
            <p>Ce lieu n'existe pas ou n'est pas (encore) publié.</p>
        <?php } else { ?>
            <h1><?= htmlspecialchars($spot->getName()) ?></h1>

            <p class="meta">
                <?= htmlspecialchars($cantons[$spot->getCantonCode()]) ?>
                · <?php if ($spot->isFree()) { ?>Gratuit<?php } else { ?>Payant<?php } ?>
                ·
                <?php if ($averageRating === null) { ?>
                    Pas encore d'avis
                <?php } else { ?>
                    ★ <?= htmlspecialchars($averageRating) ?> / <?= Review::MAX_RATING ?>
                    (<?= count($reviews) ?> avis)
                <?php } ?>
            </p>

            <aside class="warning">
                <strong>Attention :</strong> site4night ne garantit pas qu'il est permis de passer
                la nuit à cet endroit. Vérifiez toujours la réglementation cantonale et
                communale, les zones protégées et les propriétés privées.
            </aside>

            <section>
                <h2>Description</h2>
                <?php // nl2br() conserve les retours à la ligne saisis ; appliqué APRÈS l'échappement ?>
                <p><?= nl2br(htmlspecialchars($spot->getDescription())) ?></p>
            </section>

            <section>
                <h2>Informations</h2>

                <table class="details">
                    <tbody>
                    <tr>
                        <th scope="row">Coordonnées GPS</th>
                        <td><?= htmlspecialchars($spot->getLatitude()) ?>, <?= htmlspecialchars($spot->getLongitude()) ?></td>
                    </tr>

                    <tr>
                        <th scope="row">Altitude</th>
                        <td>
                        <?php if ($spot->getAltitude() === null) { ?>
                            Non renseignée
                        <?php } else { ?>
                            <?= htmlspecialchars($spot->getAltitude()) ?> m
                        <?php } ?>
                    </td>
                    </tr>

                    <tr>
                        <th scope="row">Accès</th>
                        <td><?= htmlspecialchars(ACCESS_TYPES[$accessTypeCode]) ?></td>
                    </tr>

                    <tr>
                        <th scope="row">Types d'hébergement</th>
                        <td>
                        <?php foreach ($spot->getAccommodationTypes() as $code) { ?>
                            <span class="badge"><?= htmlspecialchars(ACCOMMODATION_TYPES[$code]) ?></span>
                        <?php } ?>
                    </td>
                    </tr>

                    <tr>
                        <th scope="row">Équipements</th>
                        <td>
                        <?php if (empty($spot->getAmenities())) { ?>
                            Aucun
                        <?php } else { ?>
                            <?php foreach ($spot->getAmenities() as $code) { ?>
                                <span class="badge"><?= htmlspecialchars(AMENITIES[$code]) ?></span>
                            <?php } ?>
                        <?php } ?>
                    </td>
                    </tr>
                    </tbody>
                </table>
            </section>

            <section>
                <h2>Avis</h2>

                <?php if (empty($reviews)) { ?>
                    <p>Aucun avis pour le moment.</p>
                <?php } else { ?>
                    <?php foreach ($reviews as $review) { ?>
                        <?php $author = $usersManager->getUserById($review->getUserId()); ?>

                        <article class="review">
                            <p class="meta">
                                <strong>★ <?= htmlspecialchars($review->getRating()) ?> / <?= Review::MAX_RATING ?></strong>
                                · <?= htmlspecialchars($author !== null ? $author->getUsername() : 'Utilisateur supprimé') ?>
                                · visite le <?= htmlspecialchars($review->getVisitDate()->format('d.m.Y')) ?>
                            </p>
                            <p><?= nl2br(htmlspecialchars($review->getComment())) ?></p>
                        </article>
                    <?php } ?>
                <?php } ?>
            </section>
        <?php } ?>
    </main>

    <?php render('footer'); ?>
</body>

</html>
