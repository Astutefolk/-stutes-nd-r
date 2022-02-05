<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require("PHPMailer-master/src/Exception.php");
require("PHPMailer-master/src/PHPMailer.php");
require("PHPMailer-master/src/SMTP.php");

// Load email configuration
require_once('../server/email_config.php');

// Load email configuration
require_once('../server/email_config.php');

$mail = new PHPMailer();
$mail->IsSMTP();
$mail->Mailer = "smtp";
$mail->Host = ALT_SMTP_HOST;
$mail->Port = ALT_SMTP_PORT;
$mail->SMTPAuth = ALT_SMTP_AUTH;
$mail->SMTPSecure = ALT_SMTP_SECURE;
$mail->Username = ALT_SMTP_USERNAME;
$mail->Password = ALT_SMTP_PASSWORD;

$mail->From = "info@astutesender.com.ng";
$mail->FromName = "wel3sec";
$mail->AddAddress("jh9169441@gmail.com", "Joseph Harris");
$mail->AddReplyTo("Your Reply-to Address", "Info");

$mail->Subject = "Verification!";
$mail->Body = "Hi! is Astute?";
$mail->WordWrap = 50;

if(!$mail->Send()) {
echo 'Message was not sent.';
echo 'Mailer error: ' . $mail->ErrorInfo;
exit;
} else {
echo 'Message has been sent.';
}
?>