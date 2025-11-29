<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/Exception.php';
require 'PHPMailer/PHPMailer.php';
require 'PHPMailer/SMTP.php';

$mail = new PHPMailer(true);

try {
    //Server settings
    $mail->isSMTP();
    $mail->Host       = 'smtp.gmail.com';          // Gmail SMTP server
    $mail->SMTPAuth   = true;
    $mail->Username   = 'yourgmail@gmail.com';     // Your Gmail
    $mail->Password   = 'your-app-password';       // App password (not your Gmail login)
    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
    $mail->Port       = 587;

    //Recipients
    $mail->setFrom('yourgmail@gmail.com', 'Your Name');
    $mail->addAddress('recipient@example.com', 'Test User'); // change this to your email

    //Content
    $mail->isHTML(true);
    $mail->Subject = 'Test email from PHPMailer';
    $mail->Body    = 'If you see this, PHPMailer works!';
    $mail->AltBody = 'Plain text version for email clients that don’t support HTML.';

    $mail->send();
    echo '✅ Message has been sent successfully';
} catch (Exception $e) {
    echo "❌ Message could not be sent. Mailer Error: {$mail->ErrorInfo}";
}
