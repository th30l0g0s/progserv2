<?php
require __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/functions.php';
require_once __DIR__ . '/../src/utils/constants.php';

use Spots\SpotsManager;

// Création d'une instance de SpotsManager
$spotsManager = new SpotsManager();

// Récupération des lieux publiés
$spots = $spotsManager->getPublishedSpots();
?>

<!DOCTYPE html>
<html lang="fr">

<?php render('head', [
    'title' => "Page d'accueil | site4night",
    'description' => "site4night - Trouvez et partagez des lieux où passer la nuit en tente, 4x4 ou camping-car en Suisse",
]); ?>

<body>
    <?php render('header'); ?>

    <main>
        <section class="hero">
            <h1>Où passer la nuit ce soir ?</h1>

            <p>
                Une communauté de voyageurs référence, recherche et évalue des lieux
                pour dormir en tente, en 4x4 aménagé ou en camping-car.
            </p>

            <p><a class="button" href="./spots.php">Rechercher un lieu</a></p>
        </section>

        <section>
            <h2>Lieux publiés</h2>

            <?php if (empty($spots)) { ?>
                <p>Aucun lieu publié pour le moment.</p>
            <?php } else { ?>
                <div class="spot-grid">
                    <?php foreach ($spots as $spot) { ?>
                        <?php render('spot-card', ['spot' => $spot]); ?>
                    <?php } ?>
                </div>
            <?php } ?>
        </section>
    </main>

    <?php render('footer'); ?>
</body>

</html>
