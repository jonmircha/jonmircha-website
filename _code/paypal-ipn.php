<?php
// Leer mensaje de PayPal
$raw_post = file_get_contents('php://input');
$data = [];
parse_str($raw_post, $data);

// (Opcional) Validar contra PayPal — protocolo IPN
$req = 'cmd=_notify-validate';
foreach ($data as $k => $v) {
  $req .= "&$k=" . urlencode($v);
}

$ch = curl_init('https://ipnpb.paypal.com/cgi-bin/webscr');
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, $req);
$response = curl_exec($ch);
curl_close($ch);


// Confirmación válida
if ($response === "VERIFIED") {
  $email = $data['payer_email'];
  $paypal_id = $data['txn_id'];
  $amount = $data['mc_gross'];

  // Guarda en base de datos, envía correo, etc.
  file_put_contents("paypal-pagos.log", json_encode($data) . "\n", FILE_APPEND);
} else {
  file_put_contents("paypal-pagos.log", "{\"holi\":\"bye\",\"fecha\":\"" . date('Y-m-d H:i:s') . "\"}" . "\n", FILE_APPEND);
}
