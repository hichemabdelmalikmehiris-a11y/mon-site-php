<?php
require_once __DIR__ . '/config/mail.php';
require_once __DIR__ . '/vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$mail = new PHPMailer(true);

try {
    $mail->SMTPDebug = 2;
    $mail->Debugoutput = 'html';

    $mail->isSMTP();
    $mail->Host = MAIL_HOST;
    $mail->SMTPAuth = true;
    $mail->Username = MAIL_USERNAME;
    $mail->Password = MAIL_PASSWORD;
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
    $mail->Port = MAIL_PORT;
    $mail->CharSet = 'UTF-8';

    $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
    $mail->addAddress('testhichem0@gmail.com', 'Test');

    $mail->isHTML(true);
    $mail->Subject = 'Test email PHPMailer';
    $mail->Body = '<h2>Test OK</h2><p>Si tu reçois ce message, PHPMailer fonctionne.</p>';
    $mail->AltBody = 'Test OK - PHPMailer fonctionne.';

    $mail->send();
    echo '<h3 style="color:green">Email envoyé avec succès.</h3>';
} catch (Exception $e) {
    echo '<h3 style="color:red">Erreur :</h3>';
    echo '<pre>' . htmlspecialchars($mail->ErrorInfo) . '</pre>';
}