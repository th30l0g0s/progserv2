<?php

namespace Mails;

require_once __DIR__ . '/../../utils/autoloader.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Envoi des e-mails avec la bibliothèque PHPMailer (cours ProgServ2,
 * chapitre 10 : exemple « Envoi de mail » et solution de l'exercice 1).
 *
 * Le code du cours est placé dans une classe, comme `Database`, pour ne pas le
 * recopier dans chaque page qui envoie un e-mail (inscription, modération).
 *
 * Les informations du serveur SMTP sont lues dans `config/mail.ini` (non
 * versionné) : Mailpit en local, Infomaniak en production.
 */
class Mailer implements MailerInterface {
    const MAIL_CONFIGURATION_FILE = __DIR__ . '/../../../config/mail.ini';

    private $host;
    private $port;
    private $authentication;
    private $username;
    private $password;
    private $fromEmail;
    private $fromName;

    public function __construct() {
        // Documentation : https://www.php.net/manual/fr/function.parse-ini-file.php
        $config = parse_ini_file(self::MAIL_CONFIGURATION_FILE, true);

        if (!$config) {
            throw new Exception("Erreur lors de la lecture du fichier de configuration : " . self::MAIL_CONFIGURATION_FILE);
        }

        $this->host = $config['host'];
        $this->port = filter_var($config['port'], FILTER_VALIDATE_INT);
        $this->authentication = filter_var($config['authentication'], FILTER_VALIDATE_BOOLEAN);
        $this->username = $config['username'];
        $this->password = $config['password'];
        $this->fromEmail = $config['from_email'];
        $this->fromName = $config['from_name'];
    }

    /**
     * Envoie un e-mail à une personne.
     *
     * Le corps est du texte brut : il est échappé avec `htmlspecialchars()`
     * pour la version HTML (les sauts de ligne deviennent des `<br>` avec
     * `nl2br()`), comme dans la solution de l'exercice du cours. Un nom
     * d'utilisateur ou un motif de refus ne peut donc pas injecter du HTML
     * dans l'e-mail.
     *
     * En cas d'échec, PHPMailer lance une exception
     * (`PHPMailer\PHPMailer\Exception`) : la page qui appelle cette méthode
     * décide quoi afficher.
     */
    public function send(string $toEmail, string $toName, string $subject, string $body): void {
        // `true` : PHPMailer lance une exception en cas d'erreur
        $mail = new PHPMailer(true);

        // Serveur SMTP
        $mail->isSMTP();
        $mail->Host = $this->host;
        $mail->Port = $this->port;
        $mail->SMTPAuth = $this->authentication;
        if ($this->authentication) {
            $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
            $mail->Username = $this->username;
            $mail->Password = $this->password;
        }
        $mail->CharSet = "UTF-8";
        $mail->Encoding = "base64";

        // Expéditeur et destinataire
        $mail->setFrom($this->fromEmail, $this->fromName);
        $mail->addAddress($toEmail, $toName);

        // Contenu du mail
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = nl2br(htmlspecialchars($body));
        $mail->AltBody = $body;

        $mail->send();
    }
}
