<?php

// Fichier : app/Helpers/MailHelper.php

namespace App\Helpers;

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;
use Illuminate\Support\Facades\Log;

function sendEmail($to, $subject, $body)
{
    $mail = new PHPMailer(true);

    try {
        // Configuration du serveur
        $mail->isSMTP();
        $mail->Host       = config('mail.mailers.smtp.host');
        $mail->SMTPAuth   = true;
        $mail->Username   = config('mail.mailers.smtp.username');
        $mail->Password   = config('mail.mailers.smtp.password');
        $mail->SMTPSecure = config('mail.mailers.smtp.encryption');
        $mail->Port       = config('mail.mailers.smtp.port');
        $mail->CharSet = 'UTF-8'; // Pour s'assurer que les accents sont bien gérés

        // Destinataires
        $mail->setFrom(config('mail.from.address'), config('mail.from.name'));
        $mail->addAddress($to);

        // Contenu
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        return true;
    } catch (Exception $e) {
        // Enregistre l'erreur pour le débogage mais n'affiche rien à l'utilisateur
        Log::error("Une erreur est survenue lors de l'envoi de votre message. Veuillez réessayer Mailer Error: {$mail->ErrorInfo}");
        return false;
    }
}