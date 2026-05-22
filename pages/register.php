<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if ($session->isLoggedIn()) {
    header('Location: index.php');
    exit;
  }

  require_once(__DIR__ . '/../templates/main.tpl.php');
  require_once(__DIR__ . '/../templates/register.tpl.php');

  drawHeader($session);
  drawRegister($session);
  drawFooter();
?>
