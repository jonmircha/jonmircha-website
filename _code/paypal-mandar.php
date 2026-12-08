<?php
require_once '../_api/vendor/autoload.php';
require_once '../_api/secrets.php';
require_once '../_api/vendor/phpmailer/phpmailer/src/Exception.php';
require_once '../_api/vendor/phpmailer/phpmailer/src/PHPMailer.php';
require_once '../_api/vendor/phpmailer/phpmailer/src/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

header('Content-Type: application/json');

try {
  // retrieve JSON from POST body
  $jsonStr = file_get_contents('php://input');
  $jsonObj = json_decode($jsonStr);
  $email_paypal = $jsonObj->email;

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
    $mail->addAddress($email_paypal);

    $mail->isHTML(true);
    $mail->Subject = $email_subject;
    $mail->Body    = $email_body_html;
    $mail->AltBody = $email_body_txt;

    $mail->send();
    
    $message_email = 'El correo ha sido enviado exitosamente.';
  } catch (Exception $e) {
    $message_email = "El correo no pudo ser enviado. Error: {$mail->ErrorInfo}";
  }
  
  echo json_encode([
    'status' => 'ok',
    'customer_email' => $email_paypal,
    'message_email' => $message_email ? $message_email : "La sesión no se completo"
  ]);

  http_response_code(200);
} catch (Error $e) {
  http_response_code(500);
  echo json_encode(['error' => $e->getMessage()]);
}
