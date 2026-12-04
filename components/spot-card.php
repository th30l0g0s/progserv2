<?php
// Carte résumant un lieu.
// Variables reçues : $spot (objet Spots\Spot), $translations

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

        · <?php if ($spot->isFree()) { ?><?= htmlspecialchars($translations['prices']['free']) ?><?php } else { ?><?= htmlspecialchars($translations['prices']['paid']) ?><?php } ?>
    </p>

    <p>
        <?php foreach ($spot->getAccommodationTypes() as $code) { ?>
            <span class="badge"><?= htmlspecialchars($translations['accommodation_types'][$code]) ?></span>
        <?php } ?>
    </p>
</article>
