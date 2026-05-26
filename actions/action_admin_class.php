<?php
  declare(strict_types = 1);

  require_once(__DIR__ . '/../utils/session.php');
  $session = new Session();

  if (!$session->isLoggedIn() || !$session->isAdmin())
    die(header('Location: ../pages/index.php'));

  $session->validateCsrf($_POST['csrf'] ?? '');

  require_once(__DIR__ . '/../database/connection.db.php');
  require_once(__DIR__ . '/../database/fitnessclass.class.php');

  $db     = getDatabaseConnection();
  $action = $_POST['_action'] ?? '';
  $days   = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');

  if ($action === 'create') {
    $name        = trim($_POST['name']        ?? '');
    $type        = trim($_POST['type']        ?? '');
    $trainerId   = (int) ($_POST['trainer_id']  ?? 0);
    $dayOfWeek   = $_POST['day_of_week']        ?? '';
    $startTime   = $_POST['start_time']         ?? '';
    $endTime     = $_POST['end_time']           ?? '';
    $capacity    = (int) ($_POST['capacity']    ?? 20);
    $description = trim($_POST['description']   ?? '');

    if (!in_array($dayOfWeek, $days, true)) {
      $session->addMessage('error', 'Invalid day of week.');
    } elseif (!$name || !$type || !$startTime || !$endTime || $capacity < 1) {
      $session->addMessage('error', 'Please fill all required fields.');
    } else {
      FitnessClass::create($db, $name, $type, $trainerId > 0 ? $trainerId : null,
                           $capacity, $dayOfWeek, $startTime, $endTime,
                           $description !== '' ? $description : null);
      $session->addMessage('success', 'Class created.');
    }
    header('Location: ../pages/admin_classes.php');

  } elseif ($action === 'update') {
    $classId     = (int) ($_POST['class_id']    ?? 0);
    $name        = trim($_POST['name']          ?? '');
    $type        = trim($_POST['type']          ?? '');
    $trainerId   = (int) ($_POST['trainer_id']  ?? 0);
    $dayOfWeek   = $_POST['day_of_week']        ?? '';
    $startTime   = $_POST['start_time']         ?? '';
    $endTime     = $_POST['end_time']           ?? '';
    $capacity    = (int) ($_POST['capacity']    ?? 20);
    $description = trim($_POST['description']   ?? '');

    $class = $classId > 0 ? FitnessClass::getClass($db, $classId) : null;

    if (!$class) {
      $session->addMessage('error', 'Class not found.');
      header('Location: ../pages/admin_classes.php');
    } elseif (!in_array($dayOfWeek, $days, true)) {
      $session->addMessage('error', 'Invalid day of week.');
      header('Location: ../pages/admin_classes.php?edit=' . $classId);
    } elseif (!$name || !$type || !$startTime || !$endTime || $capacity < 1) {
      $session->addMessage('error', 'Please fill all required fields.');
      header('Location: ../pages/admin_classes.php?edit=' . $classId);
    } else {
      $class->name        = $name;
      $class->type        = $type;
      $class->trainerId   = $trainerId > 0 ? $trainerId : null;
      $class->dayOfWeek   = $dayOfWeek;
      $class->startTime   = $startTime;
      $class->endTime     = $endTime;
      $class->capacity    = $capacity;
      $class->description = $description !== '' ? $description : null;
      $class->update($db);
      $session->addMessage('success', 'Class updated.');
      header('Location: ../pages/admin_classes.php');
    }

  } elseif ($action === 'delete') {
    $classId = (int) ($_POST['class_id'] ?? 0);
    if ($classId > 0) {
      FitnessClass::delete($db, $classId);
      $session->addMessage('success', 'Class deleted.');
    }
    header('Location: ../pages/admin_classes.php');

  } else {
    header('Location: ../pages/admin_classes.php');
  }
?>
