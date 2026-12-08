<?php
session_start();
require "session_manager.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $email = trim($_POST['email']);

  if (!userExists($email)) {
    die("El correo no está autorizado.");
  }

  $existingSession = getActiveSession($email);

  // Si existe otra sesión y no coincide con la actual
  if ($existingSession && $existingSession !== session_id()) {
    die("Ya tienes una sesión activa en otro dispositivo. Ciérrala primero.");
  }

  // Crear nueva sesión segura
  $newSession = session_create_id();
  session_id($newSession);
  session_regenerate_id(true);

  // Guardar sesión en archivo
  saveSession($email, session_id());

  $_SESSION['email'] = $email;

  header("Location: index.php");
  exit;
}
?>

<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>Login simple</title>
</head>

<body>
  <h2>Iniciar sesión</h2>

  <form method="POST">
    <input type="email" name="email" placeholder="Tu correo" required>
    <button type="submit">Entrar</button>
  </form>
</body>

</html>