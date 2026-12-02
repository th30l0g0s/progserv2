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
</article>
