<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn() || !$session->isAdmin())
    die(header('Location: ../pages/index.php'));

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/equipment.class.php');

  require_once(__DIR__ . '/../templates/main.tpl.php');
  require_once(__DIR__ . '/../templates/admin_equipment.tpl.php');

  $db        = getDatabaseConnection();
  $equipment = Equipment::getAll($db);
  $editItem  = null;

  if (isset($_GET['edit']))
    $editItem = Equipment::getEquipment($db, (int) $_GET['edit']);

  drawHeader($session, 'admin');
  drawAdminEquipment($equipment, $editItem, $session);
  drawFooter();
?>
