<?php
// send_mail.php - reusable SMTP mail function using PHPMailer
require_once __DIR__ . '/PHPMailer/PHPMailerAutoload.php';

function sendMail($to, $subject, $body, $replyTo = '', $toName = '') {
    $mail = new PHPMailer();
    $mail->isSMTP();
    $mail->Host = 'smtp.gmail.com';
    $mail->SMTPAuth = true;
    $mail->Username = 'amanaprosper8@gmail.com';
    $mail->Password = 'Prosper123@$';
    $mail->SMTPSecure = 'tls';
    $mail->Port = 587;
    $mail->setFrom('amanaprosper8@gmail.com', 'MegaBrand');
    if ($toName) {
        $mail->addAddress($to, $toName);
    } else {
        $mail->addAddress($to);
    }
    if ($replyTo) {
        $mail->addReplyTo($replyTo);
    }
    $mail->isHTML(true);
    $mail->Subject = $subject;
    $mail->Body = $body;
    return $mail->send();
}
?>