<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  require_once(__DIR__ . '/../templates/main.tpl.php');
  require_once(__DIR__ . '/../templates/contact.tpl.php');

  drawHeader($session, 'contact');
  drawContact($session);
  drawFooter();
?>
