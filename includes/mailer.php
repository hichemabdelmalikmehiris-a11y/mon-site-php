<?php

require_once __DIR__ . '/../config/mail.php';
require_once __DIR__ . '/../vendor/autoload.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

function send_reservation_status_email(array $reservation, string $statusLabel): bool
{
    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = MAIL_HOST;
        $mail->SMTPAuth = true;
        $mail->Username = MAIL_USERNAME;
        $mail->Password = MAIL_PASSWORD;
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port = MAIL_PORT;
        $mail->CharSet = 'UTF-8';

        $mail->SMTPOptions = [
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
                'allow_self_signed' => true,
            ],
        ];

        $mail->setFrom(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
        $mail->addReplyTo(MAIL_FROM_ADDRESS, MAIL_FROM_NAME);
        $mail->addAddress($reservation['customer_email'], $reservation['customer_name']);

        $mail->isHTML(true);
        $mail->Subject = 'Mise à jour de votre réservation - ' . $reservation['reference_code'];

        $color = $statusLabel === 'confirmée' ? '#16a34a' : '#dc2626';

        $mail->Body = '
            <div style="font-family:Arial,sans-serif;max-width:700px;margin:auto;padding:20px;background:#f8fafc;border:1px solid #e5e7eb;border-radius:12px;">
                <h2 style="color:#111827;margin-top:0;">Bonjour ' . htmlspecialchars($reservation['customer_name']) . ',</h2>

                <p>Le statut de votre réservation a été mis à jour.</p>

                <p>
                    <strong>Référence :</strong> ' . htmlspecialchars($reservation['reference_code']) . '<br>
                    <strong>Date :</strong> ' . htmlspecialchars($reservation['event_date']) . '<br>
                    <strong>Salle :</strong> ' . htmlspecialchars($reservation['venue_name']) . '<br>
                    <strong>Type :</strong> ' . htmlspecialchars($reservation['event_type_name']) . '<br>
                    <strong>Pack :</strong> ' . htmlspecialchars($reservation['pack_name']) . '<br>
                    <strong>Total :</strong> ' . number_format((float)$reservation['total_price'], 2) . ' DA
                </p>

                <p>
                    <strong>Statut :</strong>
                    <span style="display:inline-block;padding:6px 12px;border-radius:999px;background:' . $color . ';color:#fff;">
                        ' . htmlspecialchars(ucfirst($statusLabel)) . '
                    </span>
                </p>

                <p style="margin-top:24px;">Merci pour votre confiance.</p>
                <p><strong>Event Reservation System</strong></p>
            </div>
        ';

        $mail->AltBody =
            "Bonjour " . $reservation['customer_name'] . "\n\n" .
            "Le statut de votre réservation a été mis à jour.\n\n" .
            "Référence : " . $reservation['reference_code'] . "\n" .
            "Date : " . $reservation['event_date'] . "\n" .
            "Salle : " . $reservation['venue_name'] . "\n" .
            "Type : " . $reservation['event_type_name'] . "\n" .
            "Pack : " . $reservation['pack_name'] . "\n" .
            "Total : " . number_format((float)$reservation['total_price'], 2) . " DA\n" .
            "Statut : " . ucfirst($statusLabel) . "\n\n" .
            "Merci pour votre confiance.";

        $mail->send();

        file_put_contents(
            __DIR__ . '/../mail_success.log',
            date('Y-m-d H:i:s') . ' - Email envoye a ' . $reservation['customer_email'] . ' - statut: ' . $statusLabel . PHP_EOL,
            FILE_APPEND
        );

        return true;
    } catch (Exception $e) {
        file_put_contents(
            __DIR__ . '/../mail_error.log',
            date('Y-m-d H:i:s') . ' - ' . $mail->ErrorInfo . ' - email: ' . ($reservation['customer_email'] ?? 'inconnu') . PHP_EOL,
            FILE_APPEND
        );
        return false;
    }
}