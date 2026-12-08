<?php
// session_manager.php

function getUsersFile()
{
  return __DIR__ . "/data/users.txt";
}

function getSessionsFile()
{
  return __DIR__ . "/data/sessions.txt";
}

// ----------------------------------------------
// Leer lista de usuarios permitidos
// ----------------------------------------------
function userExists($email)
{
  $file = getUsersFile();
  if (!file_exists($file)) return false;

  $users = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  return in_array($email, $users);
}

// ----------------------------------------------
// Obtener sesión activa para un usuario
// ----------------------------------------------
function getActiveSession($email)
{
  $file = getSessionsFile();
  if (!file_exists($file)) return null;

  $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

  foreach ($lines as $line) {
    list($storedEmail, $sessionId) = explode("|", $line, 2);

    if ($storedEmail === $email) {
      return $sessionId;
    }
  }
  return null;
}

// ----------------------------------------------
// Guardar sesión activa
// ----------------------------------------------
function saveSession($email, $sessionId)
{
  $file = getSessionsFile();

  // eliminar sesiones previas del usuario
  $lines = file_exists($file) ? file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) : [];

  $newLines = [];
  foreach ($lines as $line) {
    list($storedEmail, $id) = explode("|", $line, 2);
    if ($storedEmail !== $email) {
      $newLines[] = $line;
    }
  }

  // agregar la nueva sesión
  $newLines[] = "$email|$sessionId";
  file_put_contents($file, implode(PHP_EOL, $newLines) . PHP_EOL);
}

// ----------------------------------------------
// Eliminar sesión activa
// ----------------------------------------------
function deleteSession($email)
{
  $file = getSessionsFile();
  if (!file_exists($file)) return;

  $lines = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
  $newLines = [];

  foreach ($lines as $line) {
    list($storedEmail, $id) = explode("|", $line, 2);
    if ($storedEmail !== $email) {
      $newLines[] = $line;
    }
  }

  file_put_contents($file, implode(PHP_EOL, $newLines) . PHP_EOL);
}
