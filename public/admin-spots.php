<?php
require __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/functions.php';
require_once __DIR__ . '/../src/utils/constants.php';
require_once __DIR__ . '/../src/utils/auth.php';
require_once __DIR__ . '/../src/i18n/i18n.php';

use References\ReferencesManager;
use Spots\Spot;
use Spots\SpotsManager;
use Users\UsersManager;

// Démarre la session
session_start();

// Langue : traitement du formulaire de langue (avant tout affichage),
// puis chargement des traductions
handleLanguageForm();
$language = getLanguage();
$translations = loadTranslation($language);

// Page réservée aux administrateurs (sinon : connexion ou page 403)
requireAdmin();

$spotsManager = new SpotsManager();
$referencesManager = new ReferencesManager();
$usersManager = new UsersManager();

$errors = [];

// Traite la décision sur un lieu (publier ou refuser)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = getPostParameter('action');
    $spotId = filter_var(getPostParameter('spot-id'), FILTER_VALIDATE_INT);
    $reason = getPostParameter('reason');

    if ($spotId === false) {
        $errors[] = $translations['admin']['errors']['invalid'];
    } else if ($action === 'publish') {
        $spotsManager->publishSpot($spotId);

        // Redirection : le rechargement de la page ne renvoie pas la décision
        header('Location: admin-spots.php?done=published');
        exit();
    } else if ($action === 'refuse') {
        // Le motif est obligatoire (contrainte CHECK de la base) et limité à
        // la taille de la colonne
        if (empty($reason) || strlen($reason) > Spot::REFUSAL_REASON_MAX_LENGTH) {
            $errors[] = $translations['admin']['errors']['reason'] . ' ' . Spot::REFUSAL_REASON_MAX_LENGTH . ' ' . $translations['admin']['errors']['characters'] . '.';
        } else {
            $spotsManager->refuseSpot($spotId, $reason);

            header('Location: admin-spots.php?done=refused');
            exit();
        }
    } else {
        $errors[] = $translations['admin']['errors']['invalid'];
    }
}

// Lieux en attente, avec les noms des cantons
$spots = $spotsManager->getPendingSpots();
$cantons = $referencesManager->getCantons();

// Message après une décision
$done = getQueryParameter('done');
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<?php render('head', [
    'translations' => $translations,
    'title' => $translations['admin']['title'] . " | site4night",
]); ?>

<body>
    <?php render('header', ['translations' => $translations, 'language' => $language]); ?>

    <main>
        <h1><?= htmlspecialchars($translations['admin']['heading']) ?></h1>

        <?php if ($done === 'published') { ?>
            <p class="message success"><?= htmlspecialchars($translations['admin']['published']) ?></p>
        <?php } else if ($done === 'refused') { ?>
            <p class="message success"><?= htmlspecialchars($translations['admin']['refused']) ?></p>
        <?php } ?>

        <?php if (!empty($errors)) { ?>
            <div class="message error">
                <ul>
                    <?php foreach ($errors as $error) { ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>

        <?php if (empty($spots)) { ?>
            <p><?= htmlspecialchars($translations['admin']['no_spots']) ?></p>
        <?php } else { ?>
            <?php foreach ($spots as $spot) { ?>
                <?php $author = $spot->getUserId() !== null ? $usersManager->getUserById($spot->getUserId()) : null; ?>

                <article class="review moderation">
                    <h2><?= htmlspecialchars($spot->getName()) ?></h2>

                    <p class="meta">
                        <?= htmlspecialchars($cantons[$spot->getCantonCode()]) ?>
                        · <?= htmlspecialchars($spot->getLatitude()) ?>, <?= htmlspecialchars($spot->getLongitude()) ?>
                        · <?= htmlspecialchars($translations['admin']['author']) ?>
                        <?= htmlspecialchars($author !== null ? $author->getUsername() : $translations['admin']['unknown_author']) ?>
                    </p>

                    <p>
                        <?php foreach ($spot->getAccommodationTypes() as $code) { ?>
                            <span class="badge"><?= htmlspecialchars($translations['accommodation_types'][$code]) ?></span>
                        <?php } ?>
                    </p>

                    <p><?= nl2br(htmlspecialchars($spot->getDescription())) ?></p>

                    <form class="moderation-form" action="admin-spots.php" method="POST">
                        <input type="hidden" name="spot-id" value="<?= htmlspecialchars($spot->getId()) ?>">
                        <input type="hidden" name="action" value="publish">
                        <button class="button" type="submit"><?= htmlspecialchars($translations['admin']['publish']) ?></button>
                    </form>

                    <form class="moderation-form spot-form" action="admin-spots.php" method="POST">
                        <input type="hidden" name="spot-id" value="<?= htmlspecialchars($spot->getId()) ?>">
                        <input type="hidden" name="action" value="refuse">

                        <label for="reason-<?= htmlspecialchars($spot->getId()) ?>"><?= htmlspecialchars($translations['admin']['reason']) ?></label>
                        <textarea
                            id="reason-<?= htmlspecialchars($spot->getId()) ?>"
                            name="reason"
                            rows="2"
                            maxlength="<?= Spot::REFUSAL_REASON_MAX_LENGTH ?>"
                            required></textarea>

                        <button class="button" type="submit"><?= htmlspecialchars($translations['admin']['refuse']) ?></button>
                    </form>
                </article>
            <?php } ?>
        <?php } ?>
    </main>

    <?php render('footer', ['translations' => $translations]); ?>
</body>

</html>
