<?php
session_start();
require "session_manager.php";

if (!isset($_SESSION['email'])) {
  die("Acceso denegado. <a href='login.php'>Iniciar sesión</a>");
}

$email = $_SESSION['email'];
$active = getActiveSession($email);

if ($active !== session_id()) {
  session_unset();
  session_destroy();
  die("Tu sesión se cerró porque se inició sesión en otro dispositivo.");
}
