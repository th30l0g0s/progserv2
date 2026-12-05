<?php
// Variables reçues : $translations, $language (langue courante)
//
// Les liens dépendent de la session : `$_SESSION` est une superglobale,
// disponible aussi dans ce composant (voir src/utils/auth.php).
//
// Le formulaire de langue n'a pas d'attribut `action` : il est donc envoyé à
// la page courante, avec les paramètres de son URL. Il est traité par
// handleLanguageForm() (src/i18n/i18n.php) en haut de chaque page.
?>
<header class="site-header">
    <nav>
        <ul>
            <li><a class="logo" href="./index.php">site4night</a></li>
        </ul>
        <ul>
            <li><a href="./index.php"><?= htmlspecialchars($translations['header']['home']) ?></a></li>
            <li><a href="./spots.php"><?= htmlspecialchars($translations['header']['spots']) ?></a></li>

            <?php if (isLoggedIn()) { ?>
                <li><a href="./spot-create.php"><?= htmlspecialchars($translations['header']['create_spot']) ?></a></li>

                <?php if (isAdmin()) { ?>
                    <li><a href="./admin-spots.php"><?= htmlspecialchars($translations['header']['moderation']) ?></a></li>
                <?php } ?>

                <li><span class="current-user"><?= htmlspecialchars($_SESSION['username']) ?></span></li>
                <li><a class="button" href="./logout.php"><?= htmlspecialchars($translations['header']['logout']) ?></a></li>
            <?php } else { ?>
                <li><a href="./login.php"><?= htmlspecialchars($translations['header']['login']) ?></a></li>
                <li><a class="button" href="./register.php"><?= htmlspecialchars($translations['header']['register']) ?></a></li>
            <?php } ?>

            <li>
                <form class="language-form" method="POST">
                    <label for="language"><?= htmlspecialchars($translations['header']['language']) ?></label>
                    <select name="language" id="language">
                        <?php foreach (SUPPORTED_LANGUAGES as $code) { ?>
                            <option value="<?= htmlspecialchars($code) ?>" <?php if ($language === $code) echo "selected"; ?>><?= htmlspecialchars($translations['languages'][$code]) ?></option>
                        <?php } ?>
                    </select>
                    <button type="submit"><?= htmlspecialchars($translations['header']['change_language']) ?></button>
                </form>
            </li>
        </ul>
    </nav>
</header>
