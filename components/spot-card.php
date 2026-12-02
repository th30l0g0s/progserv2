<?php
// Carte résumant un lieu.
// Variable reçue : $spot (objet Spots\Spot)
// Nécessite src/utils/constants.php (libellés des types d'hébergement)

// Indique à l'éditeur (Intelephense) le type de $spot, fourni par render()
/** @var \Spots\Spot $spot */
?>
<article class="spot-card">
    <h3>
        <a href="./spot.php?id=<?= htmlspecialchars($spot->getId()) ?>"><?= htmlspecialchars($spot->getName()) ?></a>
    </h3>

    <p class="meta">
        <?= htmlspecialchars($spot->getCantonCode()) ?>

        <?php if ($spot->getAltitude() !== null) { ?>
            · <?= htmlspecialchars($spot->getAltitude()) ?> m
        <?php } ?>

        · <?php if ($spot->isFree()) { ?>Gratuit<?php } else { ?>Payant<?php } ?>
    </p>

    <p>
        <?php foreach ($spot->getAccommodationTypes() as $code) { ?>
            <span class="badge"><?= htmlspecialchars(ACCOMMODATION_TYPES[$code]) ?></span>
        <?php } ?>
    </p>
</article>
