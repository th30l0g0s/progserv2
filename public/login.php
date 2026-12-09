<?php
require __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/functions.php';
require_once __DIR__ . '/../src/utils/constants.php';
require_once __DIR__ . '/../src/utils/auth.php';
require_once __DIR__ . '/../src/i18n/i18n.php';

use Users\UsersManager;

// Démarre la session
session_start();

// Langue : traitement du formulaire de langue (avant tout affichage),
// puis chargement des traductions
handleLanguageForm();
$language = getLanguage();
$translations = loadTranslation($language);

// Si la personne est déjà connectée, la rediriger vers l'accueil
if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$username = '';
$error = '';

// Traite le formulaire de connexion (même principe que login.php dans
// l'exemple du cours)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = getPostParameter('username');
    $password = getPostParameter('password');

    if (empty($username) || empty($password)) {
        $error = $translations['login']['errors']['required'];
    } else {
        try {
            $usersManager = new UsersManager();
            $user = $usersManager->authenticate($username, $password);

            if ($user !== null) {
                // Authentification réussie : informations stockées dans la session
                $_SESSION['user_id'] = $user->getId();
                $_SESSION['username'] = $user->getUsername();
                $_SESSION['role'] = $user->getRole();

                header('Location: index.php');
                exit();
            } else {
                // Même message si le nom ou le mot de passe est faux : on
                // n'indique pas si le nom d'utilisateur existe.
                $error = $translations['login']['errors']['invalid'];
            }
        } catch (PDOException $e) {
            $error = $translations['login']['errors']['server'];
        }
    }
}

// Message après la création d'un compte (register.php) : « 1 » ou
// « mail_failed » si l'e-mail de bienvenue n'a pas pu être envoyé
$registered = getQueryParameter('registered');
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<?php render('head', [
    'translations' => $translations,
    'title' => $translations['login']['title'] . " | site4night",
]); ?>

<body>
    <?php render('header', ['translations' => $translations, 'language' => $language]); ?>

    <main>
        <h1><?= htmlspecialchars($translations['login']['heading']) ?></h1>

        <?php if ($registered === '1' || $registered === 'mail_failed') { ?>
            <p class="message success"><?= htmlspecialchars($translations['login']['registered']) ?></p>
        <?php } ?>

        <?php if ($registered === 'mail_failed') { ?>
            <p class="message error"><?= htmlspecialchars($translations['login']['mail_failed']) ?></p>
        <?php } ?>

        <?php if ($error !== '') { ?>
            <p class="message error"><?= htmlspecialchars($error) ?></p>
        <?php } ?>

        <form class="spot-form auth-form" action="login.php" method="POST">
            <label for="username"><?= htmlspecialchars($translations['login']['username']) ?></label>
            <input
                type="text"
                id="username"
                name="username"
                value="<?= htmlspecialchars($username) ?>"
                required>

            <label for="password"><?= htmlspecialchars($translations['login']['password']) ?></label>
            <input
                type="password"
                id="password"
                name="password"
                required>

            <button class="button" type="submit"><?= htmlspecialchars($translations['login']['submit']) ?></button>
        </form>

        <p>
            <?= htmlspecialchars($translations['login']['no_account']) ?>
            <a href="register.php"><?= htmlspecialchars($translations['login']['register_link']) ?></a>
        </p>
    </main>

    <?php render('footer', ['translations' => $translations]); ?>
</body>

</html>
