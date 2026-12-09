<?php
require __DIR__ . '/../src/utils/autoloader.php';
require_once __DIR__ . '/../src/utils/functions.php';
require_once __DIR__ . '/../src/utils/constants.php';
require_once __DIR__ . '/../src/utils/auth.php';
require_once __DIR__ . '/../src/i18n/i18n.php';

use Mails\Mailer;
use Users\User;
use Users\UsersManager;

// Démarre la session
session_start();

// Langue : traitement du formulaire de langue (avant tout affichage),
// puis chargement des traductions
handleLanguageForm();
$language = getLanguage();
$translations = loadTranslation($language);
$errorMessages = $translations['register']['errors'];

// Une personne déjà connectée n'a pas besoin de créer un compte
if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$usersManager = new UsersManager();

// Valeurs par défaut du formulaire (le mot de passe n'est jamais réaffiché)
$username = '';
$email = '';

$errors = [];

// Gère la soumission du formulaire
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = getPostParameter('username');
    $email = getPostParameter('email');
    $password = getPostParameter('password');
    $confirmPassword = getPostParameter('confirm-password');

    // 1. Validation des champs, avec des messages traduits
    // (les limites sont les constantes de la classe User)
    if (strlen($username) < User::USERNAME_MIN_LENGTH || strlen($username) > User::USERNAME_MAX_LENGTH) {
        $errors[] = $errorMessages['username_length'] . ' ' . User::USERNAME_MIN_LENGTH . ' ' . $errorMessages['and'] . ' ' . User::USERNAME_MAX_LENGTH . ' ' . $errorMessages['characters'] . '.';
    }

    if (strlen($email) > User::EMAIL_MAX_LENGTH || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = $errorMessages['email'];
    }

    if (strlen($password) < User::PASSWORD_MIN_LENGTH) {
        $errors[] = $errorMessages['password_length'] . ' ' . User::PASSWORD_MIN_LENGTH . ' ' . $errorMessages['characters'] . '.';
    }

    if ($password !== $confirmPassword) {
        $errors[] = $errorMessages['password_mismatch'];
    }

    // 2. Nom d'utilisateur et e-mail uniques (colonnes UNIQUE de la table)
    if (empty($errors)) {
        try {
            if ($usersManager->usernameExists($username)) {
                $errors[] = $errorMessages['username_taken'];
            }

            if ($usersManager->emailExists($email)) {
                $errors[] = $errorMessages['email_taken'];
            }
        } catch (PDOException $e) {
            $errors[] = $errorMessages['save'];
        }
    }

    // 3. Création du compte : rôle « utilisateur », langue de l'interface
    if (empty($errors)) {
        try {
            $user = new User(null, $username, $email, User::ROLE_USER, $language);
            $usersManager->addUser($user, $password);
        } catch (InvalidArgumentException $e) {
            $errors[] = $errorMessages['invalid'];
        } catch (PDOException $e) {
            // Le message technique de la base n'est pas affiché
            $errors[] = $errorMessages['save'];
        }
    }

    // 4. E-mail de bienvenue (cours ProgServ2, chapitre 10), dans la langue de
    // l'interface. Le compte est déjà créé : si l'envoi échoue, la personne
    // peut quand même se connecter, un message l'en informe.
    if (empty($errors)) {
        $registered = '1';

        try {
            $mails = $translations['mails'];
            $body = $mails['greeting'] . ' ' . $username . ",\n\n"
                . $mails['welcome_text'] . "\n\n"
                . $mails['signature'];

            $mailer = new Mailer();
            $mailer->send($email, $username, $mails['welcome_subject'], $body);
        } catch (Exception $e) {
            // Exception de PHPMailer (serveur SMTP injoignable, configuration
            // absente…) : le message technique n'est pas affiché
            $registered = 'mail_failed';
        }

        // Redirection vers la connexion, avec un message de confirmation
        header('Location: login.php?registered=' . $registered);
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="<?= htmlspecialchars($language) ?>">

<?php render('head', [
    'translations' => $translations,
    'title' => $translations['register']['title'] . " | site4night",
]); ?>

<body>
    <?php render('header', ['translations' => $translations, 'language' => $language]); ?>

    <main>
        <h1><?= htmlspecialchars($translations['register']['heading']) ?></h1>

        <?php if (!empty($errors)) { ?>
            <div class="message error">
                <p><?= htmlspecialchars($translations['register']['errors_intro']) ?></p>
                <ul>
                    <?php foreach ($errors as $error) { ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>

        <form class="spot-form auth-form" action="register.php" method="POST">
            <label for="username"><?= htmlspecialchars($translations['register']['username']) ?></label>
            <input
                type="text"
                id="username"
                name="username"
                value="<?= htmlspecialchars($username) ?>"
                minlength="<?= User::USERNAME_MIN_LENGTH ?>"
                maxlength="<?= User::USERNAME_MAX_LENGTH ?>"
                required>

            <label for="email"><?= htmlspecialchars($translations['register']['email']) ?></label>
            <input
                type="email"
                id="email"
                name="email"
                value="<?= htmlspecialchars($email) ?>"
                maxlength="<?= User::EMAIL_MAX_LENGTH ?>"
                required>

            <label for="password"><?= htmlspecialchars($translations['register']['password']) ?></label>
            <input
                type="password"
                id="password"
                name="password"
                minlength="<?= User::PASSWORD_MIN_LENGTH ?>"
                required>

            <label for="confirm-password"><?= htmlspecialchars($translations['register']['confirm_password']) ?></label>
            <input
                type="password"
                id="confirm-password"
                name="confirm-password"
                minlength="<?= User::PASSWORD_MIN_LENGTH ?>"
                required>

            <button class="button" type="submit"><?= htmlspecialchars($translations['register']['submit']) ?></button>
        </form>

        <p>
            <?= htmlspecialchars($translations['register']['have_account']) ?>
            <a href="login.php"><?= htmlspecialchars($translations['register']['login_link']) ?></a>
        </p>
    </main>

    <?php render('footer', ['translations' => $translations]); ?>
</body>

</html>
