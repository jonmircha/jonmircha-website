<?php
session_start();
require "session_manager.php";

if (isset($_SESSION['email'])) {
  deleteSession($_SESSION['email']);
}

session_unset();
session_destroy();

header("Location: login.php");
exit;
