<?php require "auth.php"; ?>
<!DOCTYPE html>
<html>

<head>
  <meta charset="UTF-8">
  <title>Página privada</title>
</head>

<body>
  <h1>Bienvenido, <?php echo htmlspecialchars($_SESSION['email']); ?></h1>
  <a href="logout.php">Cerrar sesión</a>
</body>

</html>