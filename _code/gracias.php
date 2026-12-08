<?php
require_once '../_api/vendor/autoload.php';
require_once '../_api/secrets.php';
require_once '../_api/vendor/phpmailer/phpmailer/src/Exception.php';
require_once '../_api/vendor/phpmailer/phpmailer/src/PHPMailer.php';
require_once '../_api/vendor/phpmailer/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

$stripe = new \Stripe\StripeClient($stripeSecretKey);
header('Content-Type: application/json');

try {
  // retrieve JSON from POST body
  $jsonStr = file_get_contents('php://input');
  $jsonObj = json_decode($jsonStr);
  $session = $stripe->checkout->sessions->retrieve($jsonObj->session_id);

  if ($jsonObj->workshop == "dwm") {
    $email_subject = $email_subject_dwm;
    $email_body_html = $email_body_html_dwm;
    $email_body_txt = $email_body_txt_dwm;
  } else if ($jsonObj->workshop == "iam") {
    $email_subject = $email_subject_iam;
    $email_body_html = $email_body_html_iam;
    $email_body_txt = $email_body_txt_iam;
  }

  if ($session->status == "complete") {
    $mail = new PHPMailer(true);
    try {
      $mail->isSMTP();
      $mail->Host = $email_host;
      $mail->SMTPAuth = true;
      $mail->Username = $email_user;
      $mail->Password = $email_password;
      $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
      $mail->Port = 587;

      $mail->setFrom('hola@jonmircha.com', 'Jonathan MirCha');
      $mail->addAddress($session->customer_details->email);

      $mail->isHTML(true);
      $mail->Subject = $email_subject;
      $mail->Body    = $email_body_html;
      $mail->AltBody = $email_body_txt;

      $mail->send();

      $message_email = 'El correo ha sido enviado exitosamente.';
    } catch (Exception $e) {
      $message_email = "El correo no pudo ser enviado. Error: {$mail->ErrorInfo}";
    }
  }

  echo json_encode([
    'status' => $session->status,
    'customer_email' => $session->customer_details->email,
    'message_email' => $message_email ? $message_email : "La sesión no se completo"
  ]);

  http_response_code(200);
} catch (Error $e) {
  http_response_code(500);
  echo json_encode(['error' => $e->getMessage()]);
}
