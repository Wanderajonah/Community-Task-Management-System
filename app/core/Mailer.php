<?php
declare(strict_types=1);

final class Mailer
{
    public static function send(string $to, string $subject, string $html): bool
    {
        if (class_exists('\PHPMailer\PHPMailer\PHPMailer')) {
            $mailClass = '\PHPMailer\PHPMailer\PHPMailer';
            $mail = new $mailClass(true);
            $mail->setFrom(config('app.mail_from'), config('app.name'));
            $mail->addAddress($to);
            $mail->isHTML(true);
            $mail->Subject = $subject;
            $mail->Body = $html;
            return $mail->send();
        }
        return mail($to, $subject, strip_tags($html), 'From: ' . config('app.mail_from'));
    }
}
