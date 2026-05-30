<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn() || !$session->isAdmin())
    die(header('Location: ../pages/index.php'));

  $session->validateCsrf($_POST['csrf'] ?? '');

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/equipment.class.php');

  $db     = getDatabaseConnection();
  $action = $_POST['_action'] ?? '';

  if ($action === 'create') {
    $name     = trim($_POST['name']     ?? '');
    $type     = trim($_POST['type']     ?? '');
    $status   = $_POST['status']        ?? 'available';
    $quantity = (int) ($_POST['quantity'] ?? 1);

    if (!in_array($status, array('available', 'maintenance'), true))
      $status = 'available';

    if (!$name || !$type || $quantity < 1) {
      $session->addMessage('error', 'Please fill all required fields.');
    } else {
      Equipment::create($db, $name, $type, $status, $quantity);
      $session->addMessage('success', 'Equipment added.');
    }
    header('Location: ../pages/admin_equipment.php');

  } elseif ($action === 'update') {
    $equipId  = (int) ($_POST['equipment_id'] ?? 0);
    $name     = trim($_POST['name']           ?? '');
    $type     = trim($_POST['type']           ?? '');
    $status   = $_POST['status']              ?? 'available';
    $quantity = (int) ($_POST['quantity']     ?? 1);

    if (!in_array($status, array('available', 'maintenance'), true))
      $status = 'available';

    $item = $equipId > 0 ? Equipment::getEquipment($db, $equipId) : null;

    if (!$item) {
      $session->addMessage('error', 'Equipment not found.');
      header('Location: ../pages/admin_equipment.php');
    } elseif (!$name || !$type || $quantity < 1) {
      $session->addMessage('error', 'Please fill all required fields.');
      header('Location: ../pages/admin_equipment.php?edit=' . $equipId);
    } else {
      $item->name     = $name;
      $item->type     = $type;
      $item->status   = $status;
      $item->quantity = $quantity;
      $item->save($db);
      $session->addMessage('success', 'Equipment updated.');
      header('Location: ../pages/admin_equipment.php');
    }

  } elseif ($action === 'delete') {
    $equipId = (int) ($_POST['equipment_id'] ?? 0);
    if ($equipId > 0) {
      Equipment::delete($db, $equipId);
      $session->addMessage('success', 'Equipment deleted.');
    }
    header('Location: ../pages/admin_equipment.php');

  } else {
    header('Location: ../pages/admin_equipment.php');
  }
?>
