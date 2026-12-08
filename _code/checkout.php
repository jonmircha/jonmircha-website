<?php
require_once '../_api/vendor/autoload.php';
require_once '../_api/secrets.php';

$stripe = new \Stripe\StripeClient($stripeSecretKey);

$json = file_get_contents("php://input");
$data = json_decode($json);
$currency = $data->currency;
$price = "";
//$YOUR_DOMAIN = 'http://localhost:4242';
$YOUR_DOMAIN = 'https://jonmircha.com';

header('Content-Type: application/json');

if($currency == "usd") {
  $price = "price_1QIMsmJjUCWiXjJ4rCd8rrnW";
} else if($currency == "mxn") {
  $price = "price_1QIMtRJjUCWiXjJ4XZQSHFJv";
} elseif ($currency == "eur") {
  $price = "price_1QIMv5JjUCWiXjJ4oyXy4eBq";
} elseif ($currency == "cop") {
  $price = "price_1QIPSTJjUCWiXjJ4YDGbaVpY";
} elseif ($currency == "pen") {
  $price = "price_1QIMzJJjUCWiXjJ4PNnQXSVx";
} elseif ($currency == "ars") {
  $price = "price_1QIN2aJjUCWiXjJ4i5CxJb6E";
} elseif ($currency == "clp") {
  $price = "price_1QINGbJjUCWiXjJ4HDQfhJsR";
} elseif ($currency == "uyu") {
  $price = "price_1QINISJjUCWiXjJ4YC9LfeNj";
} elseif ($currency == "bob") {
  $price = "price_1QINKMJjUCWiXjJ4kwOR0Dsp";
} elseif ($currency == "brl") {
  $price = "price_1QINMeJjUCWiXjJ4EKjdw8mV";
} else {
  $price="price_1QIMsmJjUCWiXjJ4rCd8rrnW";
}

$checkout_session = $stripe->checkout->sessions->create([
  'ui_mode' => 'embedded',
  'line_items' => [[
    'price' => $price,
    'quantity' => 1,
  ]],
   'allow_promotion_codes' => true,
  'mode' => 'payment',
  'return_url' => $YOUR_DOMAIN . '/gracias?session_id={CHECKOUT_SESSION_ID}',
]);

echo json_encode(array(
  'clientSecret' => $checkout_session->client_secret,
));

