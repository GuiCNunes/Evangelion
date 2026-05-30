<?php

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if ($session->isLoggedIn()) {
    header('Location: index.php');
    exit;
  }

  require_once(__DIR__ . '/../templates/main.tpl.php');
  require_once(__DIR__ . '/../templates/login.tpl.php');

  drawHeader($session);
  drawLogin($session);
  drawFooter();
?>
